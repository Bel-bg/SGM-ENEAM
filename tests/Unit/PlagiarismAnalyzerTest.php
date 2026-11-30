<?php

use App\Services\Plagiarism\PhraseSegmenter;
use App\Services\Plagiarism\PlagiarismAnalyzer;

function makeAnalyzer(): PlagiarismAnalyzer
{
    return new PlagiarismAnalyzer(new PhraseSegmenter);
}

function plagiatReferenceText(): string
{
    return 'La gestion des mémoires universitaires représente un enjeu majeur pour les établissements d’enseignement supérieur. '
        .'La numérisation des archives permet de préserver les travaux des étudiants et de faciliter leur consultation. '
        .'Un circuit de validation clair garantit la qualité scientifique des documents publiés. '
        .'Les bibliothécaires assurent la diffusion des mémoires auprès du public.';
}

/**
 * @return array{id: int, titre: string, auteur: string, annee: string, filiere: string, text: string}
 */
function plagiatReference(int $id = 1, string $titre = 'Gestion des mémoires', ?string $text = null): array
{
    return [
        'id' => $id,
        'titre' => $titre,
        'auteur' => 'A. Koffi',
        'annee' => '2020',
        'filiere' => 'GLSI',
        'text' => $text ?? plagiatReferenceText(),
    ];
}

test('a document identical to a corpus thesis is detected as plagiarism', function () {
    $result = makeAnalyzer()->analyze([plagiatReference()], plagiatReferenceText());

    expect($result['global_score'])->toBeGreaterThan(90.0)
        ->and($result['is_plagiarism'])->toBeTrue()
        ->and($result['flagged_phrases'])->toBeGreaterThan(0)
        ->and($result['sources'])->toHaveCount(1)
        ->and($result['sources'][0]['id'])->toBe(1)
        ->and($result['sources'][0]['is_flagged'])->toBeTrue()
        ->and($result['passages'])->not->toBeEmpty()
        ->and($result['passages'][0]['source_titre'])->toBe('Gestion des mémoires');
});

test('the shared ENEAM template does not create false positives', function () {
    $template = "RÉPUBLIQUE DU BÉNIN\n"
        ."UNIVERSITÉ D'ABOMEY-CALAVI\n"
        ."ÉCOLE NATIONALE D'ÉCONOMIE APPLIQUÉE ET DE MANAGEMENT\n\n"
        ."DÉDICACE\n"
        ."Je dédie ce travail à ma famille et à tous mes proches qui m’ont soutenu pendant ces années d’études.\n\n"
        ."REMERCIEMENTS\n"
        ."Je remercie mon encadreur pour sa disponibilité et ses conseils avisés tout au long de ce travail.\n\n";

    $bibliographie = "BIBLIOGRAPHIE\nAuteur, Ouvrage, Éditeur, 2020.\n";

    $bodyA = "INTRODUCTION\n"
        .'La gestion des mémoires universitaires représente un enjeu majeur pour les établissements d’enseignement supérieur. '
        .'La numérisation des archives permet de préserver les travaux des étudiants et de faciliter leur consultation. '
        ."Un circuit de validation clair garantit la qualité scientifique des documents publiés.\n";

    $bodyB = "INTRODUCTION\n"
        .'La culture du maïs dans la commune centrale dépend fortement de la pluviométrie annuelle et de la qualité des sols. '
        .'Les coopératives villageoises mutualisent leurs équipements agricoles pour réduire les coûts de production. '
        ."Les rendements progressent lorsque les semences améliorées sont associées à une fertilisation raisonnée.\n";

    $result = makeAnalyzer()->analyze(
        [plagiatReference(1, 'Mémoire A', $template.$bodyA.$bibliographie)],
        $template.$bodyB.$bibliographie,
    );

    expect($result['global_score'])->toBeLessThan(20.0)
        ->and($result['is_plagiarism'])->toBeFalse()
        ->and($result['passages'])->toBeEmpty();
});

test('a quotation between quotes is not counted as plagiarism', function () {
    $citation = '« '.plagiatReferenceText().' »';

    $submitted = $citation.' '
        .'Les étudiants préparent leurs soutenances dans les salles de l’université et le jury évalue la méthodologie du travail. '
        .'La bibliothèque numérique facilite l’accès aux travaux des promotions précédentes pour l’ensemble des apprenants.';

    $result = makeAnalyzer()->analyze([plagiatReference(1, 'Mémoire cité', $citation)], $submitted);

    expect($result['global_score'])->toBeLessThan(20.0)
        ->and($result['is_plagiarism'])->toBeFalse()
        ->and($result['flagged_phrases'])->toBe(0);
});

test('the fast prefilter keeps the copied thesis among a large corpus', function () {
    $references = [];

    for ($index = 1; $index <= 12; $index++) {
        $references[] = plagiatReference($index, "Mémoire {$index}", "Le chapitre {$index} analyse la culture du maïs dans la commune numéro {$index} et les rendements observés. "
            ."Les sols argileux de la zone {$index} demandent une irrigation régulière pendant la saison sèche. "
            ."Les coopératives villageoises {$index} mutualisent leurs équipements agricoles pour réduire les coûts.");
    }

    $references[7] = plagiatReference(8, 'Gestion des mémoires', plagiatReferenceText());

    $result = makeAnalyzer()->analyze($references, plagiatReferenceText());

    expect($result['reference_documents'])->toBe(12)
        ->and($result['prefiltered_documents'])->toBe(10)
        ->and($result['is_plagiarism'])->toBeTrue()
        ->and($result['sources'][0]['id'])->toBe(8);
});

test('unrelated documents stay under the threshold', function () {
    $submitted = 'Le climat de la région côtière connaît une saison des pluies particulièrement longue cette année. '
        .'Les agriculteurs adaptent leurs cultures aux variations de température et d’humidité. '
        .'Les marchés locaux proposent des produits frais issus des exploitations voisines. '
        .'La biodiversité marine reste menacée par la pollution des eaux.';

    $result = makeAnalyzer()->analyze([plagiatReference()], $submitted);

    expect($result['global_score'])->toBeLessThan(20.0)
        ->and($result['is_plagiarism'])->toBeFalse();
});

test('a partially copied document is flagged', function () {
    $submitted = 'La gestion des mémoires universitaires représente un enjeu majeur pour les établissements d’enseignement supérieur. '
        .'Un circuit de validation clair garantit la qualité scientifique des documents publiés. '
        .'Les étudiants préparent leurs soutenances dans les salles de l’université. '
        .'Le jury évalue la pertinence de la méthodologie et la clarté du propos.';

    $result = makeAnalyzer()->analyze([plagiatReference()], $submitted);

    expect($result['global_score'])->toBeGreaterThan(20.0)
        ->and($result['is_plagiarism'])->toBeTrue()
        ->and($result['flagged_phrases'])->toBeGreaterThanOrEqual(2)
        ->and($result['sources'][0]['is_flagged'])->toBeTrue();
});

test('only the thesis actually copied is flagged among several corpus documents', function () {
    $unrelated = 'Le climat de la région côtière connaît une saison des pluies particulièrement longue cette année. '
        .'Les agriculteurs adaptent leurs cultures aux variations de température et d’humidité. '
        .'Les marchés locaux proposent des produits frais issus des exploitations voisines. '
        .'La biodiversité marine reste menacée par la pollution des eaux.';

    $result = makeAnalyzer()->analyze(
        [
            plagiatReference(1, 'Climat et agriculture', $unrelated),
            plagiatReference(2, 'Gestion des mémoires'),
        ],
        plagiatReferenceText(),
    );

    $sources = collect($result['sources'])->keyBy('id');

    expect($sources[2]['is_flagged'])->toBeTrue()
        ->and($sources[2]['score'])->toBeGreaterThan(90.0)
        ->and($sources->get(1)['is_flagged'] ?? false)->toBeFalse()
        ->and($sources[2]['titre'])->toBe('Gestion des mémoires');
});

test('an empty corpus is rejected', function () {
    expect(fn () => makeAnalyzer()->analyze([], plagiatReferenceText()))
        ->toThrow(InvalidArgumentException::class);
});

test('corpus documents without text are rejected', function () {
    expect(fn () => makeAnalyzer()->analyze([plagiatReference(1, 'Vide', '')], plagiatReferenceText()))
        ->toThrow(InvalidArgumentException::class);
});

test('an empty submitted document is rejected', function () {
    expect(fn () => makeAnalyzer()->analyze([plagiatReference()], ''))
        ->toThrow(InvalidArgumentException::class);
});
