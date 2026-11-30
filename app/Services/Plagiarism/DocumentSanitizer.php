<?php

namespace App\Services\Plagiarism;

use Illuminate\Support\Str;

/**
 * Isole le corps du mémoire avant comparaison.
 *
 * Tous les mémoires de l'ENEAM partagent le même canevas (page de garde
 * administrative, dédicace, remerciements, sigles, sommaire, bibliographie,
 * annexes). Comparés bruts, deux mémoires sans rapport affichent 15 à 25 % de
 * similitudes. On ne conserve donc que le texte compris entre l'introduction
 * et la bibliographie.
 */
class DocumentSanitizer
{
    private const MAX_BOILERPLATE_LENGTH = 90;

    private const MIN_BODY_LENGTH = 200;

    /**
     * Lignes de canevas à retirer, où qu'elles apparaissent.
     *
     * @var list<string>
     */
    private const BOILERPLATE_LINES = [
        'republique du benin',
        'presidence de la republique',
        "ministere de l'enseignement superieur",
        "ministere de l'enseignement superieur et de la recherche scientifique",
        "universite d'abomey calavi",
        "ecole nationale d'economie appliquee et de management",
        'sgm eneam',
        'eneam',
        'uac',
        'annee academique',
        'annee scolaire',
        'memoire de fin de cycle',
        'memoire de fin d etudes',
        'memoire professionnel',
        "pour l'obtention du diplome",
        'presente par',
        'sous la direction de',
        'sous la supervision de',
        'sous la direction',
        'soutenu le',
        'dedicace',
        'dedicaces',
        'remerciements',
        'avant propos',
        'sigles et abreviations',
        'liste des sigles',
        'liste des abreviations',
        'sommaire',
        'table des matieres',
        'liste des tableaux',
        'liste des figures',
        'resume',
        'abstract',
    ];

    /**
     * @var list<string>
     */
    private const INTRO_HEADINGS = [
        'introduction',
    ];

    /**
     * @var list<string>
     */
    private const END_HEADINGS = [
        'bibliographie',
        'webographie',
        'references bibliographiques',
        'annexes',
        'annexe',
        'table des matieres',
        'liste des annexes',
    ];

    /**
     * Ne conserve que le corps du mémoire (introduction → conclusion).
     */
    public function sanitize(string $text): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $lines = preg_split('/\n/u', $text) ?: [];

        $lines = array_values(array_filter(
            $lines,
            fn (string $line): bool => ! $this->isBoilerplate($line),
        ));

        $body = '';

        foreach ($this->findHeadings($lines, self::INTRO_HEADINGS) as $start) {
            $candidate = $this->sliceBody($lines, $start);

            // Certains mémoires listent « introduction » dans leur table des
            // matières : le vrai corps est celui qui laisse le plus de texte.
            if ($this->isBetterBody($candidate, $body)) {
                $body = $candidate;
            }
        }

        if (mb_strlen($body) < self::MIN_BODY_LENGTH) {
            return trim($text);
        }

        return $body;
    }

    /**
     * Un sommaire, même sans numéros, peut être plus long que le vrai corps
     * lorsqu'il détaille de longs intitulés. On privilégie donc le candidat qui
     * contient le plus de prose (lignes terminées par une ponctuation de fin de
     * phrase), puis, à égalité, le plus long.
     */
    private function isBetterBody(string $candidate, string $current): bool
    {
        $candidateProse = $this->proseLength($candidate);
        $currentProse = $this->proseLength($current);

        if ($candidateProse !== $currentProse) {
            return $candidateProse > $currentProse;
        }

        return mb_strlen($candidate) > mb_strlen($current);
    }

    private function proseLength(string $text): int
    {
        $length = 0;

        foreach (preg_split('/\n/u', $text) ?: [] as $line) {
            if (preg_match('/[.!?;]\s*$/u', trim($line)) === 1) {
                $length += mb_strlen($line);
            }
        }

        return $length;
    }

    /**
     * @param  list<string>  $lines
     */
    private function sliceBody(array $lines, int $start): string
    {
        $end = $this->findHeading(array_slice($lines, $start), self::END_HEADINGS);

        // $end est compté depuis $start, et null découpe jusqu'à la fin.
        return trim(implode("\n", array_slice($lines, $start, $end)));
    }

    private function isBoilerplate(string $line): bool
    {
        $normalized = $this->normalize($line);

        if ($normalized === '' || mb_strlen($normalized) > self::MAX_BOILERPLATE_LENGTH) {
            return false;
        }

        foreach (self::BOILERPLATE_LINES as $needle) {
            if (str_starts_with($normalized, $this->normalize($needle))) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  list<string>  $lines
     * @param  list<string>  $headings
     * @return list<int>
     */
    private function findHeadings(array $lines, array $headings): array
    {
        $indices = [];
        $offset = 0;

        while (($index = $this->findHeading($lines, $headings, $offset)) !== null) {
            $indices[] = $index;
            $offset = $index + 1;
        }

        return $indices;
    }

    /**
     * @param  list<string>  $lines
     * @param  list<string>  $headings
     */
    private function findHeading(array $lines, array $headings, int $offset = 0): ?int
    {
        for ($index = $offset; $index < count($lines); $index++) {
            // La normalisation a déjà supprimé points et tirets : ne reste que
            // la numérotation éventuelle du titre (« 1. Introduction »).
            $normalized = preg_replace('/^\d+\s*/', '', $this->normalize($lines[$index])) ?? '';

            if ($normalized === '') {
                continue;
            }

            foreach ($headings as $heading) {
                $needle = $this->normalize($heading);

                if (! str_starts_with($normalized, $needle)) {
                    continue;
                }

                $remainder = mb_substr($normalized, mb_strlen($needle));

                // Le titre doit être un mot entier, pas le début d'un autre mot.
                if ($remainder !== '' && ! str_starts_with($remainder, ' ')) {
                    continue;
                }

                // Ignorer les entrées de sommaire du type « INTRODUCTION 01. ».
                if (preg_match('/^\s*\d/u', $remainder) === 1) {
                    continue;
                }

                return $index;
            }
        }

        return null;
    }

    private function normalize(string $text): string
    {
        $normalized = Str::ascii(mb_strtolower($text, 'UTF-8'));
        $normalized = preg_replace('/[^a-z0-9]+/', ' ', $normalized) ?? $normalized;

        return trim(preg_replace('/\s+/', ' ', $normalized) ?? $normalized);
    }
}
