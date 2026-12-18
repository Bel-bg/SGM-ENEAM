<?php

use App\Models\AnneeAcademique;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\Role;
use App\Models\User;
use App\Services\Memoire\GeminiMemoireExtractor;
use App\Services\Memoire\GeminiResumeExtractor;
use App\Services\Plagiarism\TextExtractor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

function archiveUserWithRole(string $role): User
{
    $roleModel = Role::firstOrCreate(['nom' => $role]);
    $user = User::factory()->create();
    $user->roles()->attach($roleModel);

    return $user;
}

function archiveFiliere(): Filiere
{
    return Filiere::firstOrCreate(
        ['nom' => 'Informatique de Gestion'],
        ['code' => 'IG']
    );
}

beforeEach(function () {
    Storage::fake('local');
    Storage::fake('public');
});

test('the librarian and admin can open the old thesis import page', function (string $role) {
    $user = archiveUserWithRole($role);

    $this->actingAs($user)
        ->get(route('admin.archives.create'))
        ->assertOk()
        ->assertSee('Importer un ancien mémoire');
})->with(['bibliothecaire', 'admin']);

test('department heads and students cannot access the old thesis import page', function (string $role) {
    $user = archiveUserWithRole($role);

    $this->actingAs($user)
        ->get(route('admin.archives.create'))
        ->assertForbidden();
})->with(['chef_departement', 'etudiant']);

test('the librarian sidebar shows the import old thesis link', function () {
    $biblio = archiveUserWithRole('bibliothecaire');

    $this->actingAs($biblio)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Importer un ancien mémoire');
});

test('gemini resume extractor returns the exact verbatim resume and errors when none is found', function () {
    config([
        'services.gemini.key' => 'fake-test-key',
        'services.gemini.model' => 'gemini-2.5-flash',
    ]);

    $exactResume = 'Ce mémoire étudie la conception d’un système d’archivage numérique pour l’ENEAM.';

    Http::fake([
        'https://generativelanguage.googleapis.com/*' => Http::sequence()
            ->push([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'found' => true,
                                'resume' => $exactResume,
                                'reason' => null,
                            ]),
                        ]],
                    ],
                ]],
            ], 200)
            ->push([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'found' => false,
                                'resume' => null,
                                'reason' => 'Aucun résumé détecté dans les 10 premières pages.',
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
    ]);

    $extractor = new GeminiResumeExtractor;

    expect($extractor->extract("--- Page 1 ---\nRÉSUMÉ\n".$exactResume))
        ->toBe($exactResume);

    expect(fn () => $extractor->extract("--- Page 1 ---\nIntroduction sans résumé."))
        ->toThrow(RuntimeException::class, 'Aucun résumé détecté dans les 10 premières pages.');
});

test('the librarian can import an old thesis via chunked upload with gemini resume extraction', function () {
    $biblio = archiveUserWithRole('bibliothecaire');
    $filiere = archiveFiliere();
    $uploadId = (string) Str::uuid();
    $pdfContent = '%PDF-1.4'."\n".str_repeat('Archive content ', 90);
    $exactResume = 'Résumé exact détecté mot pour mot dans les dix premières pages du mémoire.';

    $this->mock(TextExtractor::class, function ($mock) {
        $mock->shouldReceive('extractFirstPages')
            ->once()
            ->andReturn('--- Page 2 ---\nRÉSUMÉ\nRésumé exact détecté mot pour mot dans les dix premières pages du mémoire.');
        $mock->shouldReceive('extract')
            ->once()
            ->andReturn('Contenu textuel complet de l’ancien mémoire pour la base anti-plagiat.');
    });

    $this->mock(GeminiMemoireExtractor::class, function ($mock) use ($exactResume) {
        $mock->shouldReceive('extract')
            ->once()
            ->andReturn([
                'titre' => 'Système d’information hospitalier au Bénin',
                'auteur' => 'KPADONOU Clarisse',
                'mots_cles' => 'SIH, santé, numérique',
                'encadreur_nom' => 'Dr. Maurice Comlan',
                'annee' => '2019',
                'filiere' => 'Informatique de Gestion',
                'resume' => $exactResume,
            ]);
    });

    $this->actingAs($biblio)->post(route('admin.archives.upload'), [
        'upload_id' => $uploadId,
        'slot' => 'archive',
        'index' => 0,
        'total' => 1,
        'chunk' => UploadedFile::fake()->createWithContent('chunk.part', $pdfContent),
    ], ['Accept' => 'application/json'])->assertOk();

    $analyzeResponse = $this->actingAs($biblio)->postJson(route('admin.archives.analyze-resume'), [
        'upload_id' => $uploadId,
        'total' => 1,
    ]);

    $analyzeResponse->assertOk()
        ->assertJsonPath('upload_id', $uploadId)
        ->assertJsonPath('resume', $exactResume);

    $response = $this->actingAs($biblio)->postJson(route('admin.archives.store'), [
        'upload_id' => $uploadId,
        'total' => 1,
        'titre' => 'Système d’information hospitalier au Bénin',
        'auteur' => 'KPADONOU Clarisse',
        'filiere_id' => $filiere->id,
        'annee' => '2019',
        'encadreur_nom' => 'Dr. Maurice Comlan',
        'mots_cles' => 'SIH, santé, numérique',
        'resume' => $exactResume,
    ]);

    $response->assertCreated()
        ->assertJsonPath('memoire.titre', 'Système d’information hospitalier au Bénin')
        ->assertJsonPath('memoire.auteur', 'KPADONOU Clarisse')
        ->assertJsonPath('memoire.resume', $exactResume)
        ->assertJsonPath('texte_extrait', true);

    $memoire = Memoire::where('titre', 'Système d’information hospitalier au Bénin')->first();
    expect($memoire)->not->toBeNull();
    expect($memoire->statut)->toBe('archive');
    expect($memoire->resume)->toBe($exactResume);
    expect($memoire->etudiant_id)->toBeNull();
    expect($memoire->filiere_id)->toBe($filiere->id);
    expect($memoire->annee)->toBe('2019');
    expect(Storage::disk('public')->exists($memoire->fichier_pdf))->toBeTrue();

    $this->get(route('catalogue-index'))
        ->assertOk()
        ->assertSee('Système d’information hospitalier au Bénin')
        ->assertSee('KPADONOU Clarisse')
        ->assertSee('Promotion 2019');

    $this->get(route('catalogue-details', $memoire->id))
        ->assertOk()
        ->assertSee('Système d’information hospitalier au Bénin')
        ->assertSee($exactResume);

    $this->get(route('catalogue.fichier', $memoire->id))
        ->assertOk();
});

test('the librarian import fails and cleans up the pdf when gemini finds no resume', function () {
    $biblio = archiveUserWithRole('bibliothecaire');
    $filiere = archiveFiliere();

    $this->mock(TextExtractor::class, function ($mock) {
        $mock->shouldReceive('extractFirstPages')
            ->once()
            ->andReturn('--- Page 1 ---\nPage de garde sans résumé.');
    });

    $this->mock(GeminiResumeExtractor::class, function ($mock) {
        $mock->shouldReceive('extract')
            ->once()
            ->andThrow(new RuntimeException('Aucun résumé n’a été détecté dans les 10 premières pages du mémoire.'));
    });

    $pdf = UploadedFile::fake()->createWithContent('sans-resume.pdf', '%PDF-1.4'."\n".str_repeat('0', 1200));

    $this->actingAs($biblio)->postJson(route('admin.archives.store'), [
        'titre' => 'Mémoire sans résumé',
        'auteur' => 'AGBO Fidèle',
        'filiere_id' => $filiere->id,
        'annee' => '2015',
        'fichier_pdf' => $pdf,
    ])->assertStatus(422)
        ->assertJsonPath('message', 'Aucun résumé n’a été détecté dans les 10 premières pages du mémoire.');

    expect(Memoire::where('titre', 'Mémoire sans résumé')->exists())->toBeFalse();
    expect(Storage::disk('public')->allFiles('memoires'))->toBeEmpty();
});

test('student upload extracts exact resume via gemini and preserves plagiarism detection', function () {
    $student = archiveUserWithRole('etudiant');
    $filiere = archiveFiliere();
    $annee = AnneeAcademique::create([]);
    Etudiant::create([
        'user_id' => $student->id,
        'matricule' => 'ETU-TEST-001',
        'filiere_id' => $filiere->id,
    ]);

    $corpusText = 'La digitalisation des services financiers améliore la traçabilité comptable et la performance opérationnelle des institutions de microfinance au Bénin. '
        .'Les systèmes d’information modernes réduisent les délais de traitement tout en renforçant la sécurité des données.';

    Memoire::create([
        'titre' => 'Référence existante',
        'auteur' => 'Auteur Référence',
        'annee' => '2024',
        'filiere' => $filiere->nom,
        'texte' => $corpusText,
        'statut' => 'archive',
    ]);

    $exactResume = 'Ce travail analyse l’impact de la digitalisation sur les institutions financières.';

    $this->mock(TextExtractor::class, function ($mock) use ($corpusText) {
        $mock->shouldReceive('extractFirstPages')
            ->once()
            ->andReturn("--- Page 2 ---\nRÉSUMÉ\nCe travail analyse l’impact de la digitalisation sur les institutions financières.");
        $mock->shouldReceive('extract')
            ->once()
            ->andReturn($corpusText);
    });

    $this->mock(GeminiResumeExtractor::class, function ($mock) use ($exactResume) {
        $mock->shouldReceive('extract')
            ->once()
            ->andReturn($exactResume);
    });

    $pdf = UploadedFile::fake()->createWithContent('memoire-etudiant.pdf', '%PDF-1.4'."\n".str_repeat('A', 1200));

    $this->actingAs($student)->post(route('etudiant.memoires.store'), [
        'titre' => 'Mémoire Étudiant Test',
        'filiere_id' => $filiere->id,
        'annee_academique_id' => $annee->id,
        'mots_cles' => 'finance, digitalisation',
        'fichier_pdf' => $pdf,
        'certifie_original' => '1',
    ])->assertRedirect(route('etudiant.dashboard'));

    $memoire = Memoire::where('titre', 'Mémoire Étudiant Test')->first();
    expect($memoire)->not->toBeNull();
    expect($memoire->resume)->toBe($exactResume);
    expect((float) $memoire->taux_plagiat)->toBeGreaterThan(0.0);
});

test('the librarian can update and delete an imported old thesis', function () {
    $biblio = archiveUserWithRole('bibliothecaire');
    $filiere = archiveFiliere();

    Storage::disk('public')->put('memoires/ancien.pdf', '%PDF-1.4 test');

    $memoire = Memoire::create([
        'etudiant_id' => null,
        'filiere_id' => $filiere->id,
        'filiere' => $filiere->nom,
        'annee' => '2018',
        'auteur' => 'Ancien Auteur',
        'titre' => 'Ancien Titre',
        'fichier_pdf' => 'memoires/ancien.pdf',
        'statut' => 'archive',
    ]);

    $this->actingAs($biblio)->patch(route('admin.archives.update', $memoire), [
        'titre' => 'Titre Corrigé',
        'auteur' => 'Auteur Corrigé',
        'filiere_id' => $filiere->id,
        'annee' => '2018',
    ])->assertRedirect(route('admin.memoires.archives'));

    $memoire->refresh();
    expect($memoire->titre)->toBe('Titre Corrigé');
    expect($memoire->auteur)->toBe('Auteur Corrigé');

    $this->actingAs($biblio)->delete(route('admin.archives.destroy', $memoire))
        ->assertRedirect();

    expect(Memoire::find($memoire->id))->toBeNull();
    expect(Storage::disk('public')->exists('memoires/ancien.pdf'))->toBeFalse();
});
