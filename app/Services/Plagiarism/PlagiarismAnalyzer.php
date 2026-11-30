<?php

namespace App\Services\Plagiarism;

use Illuminate\Support\Str;
use InvalidArgumentException;

class PlagiarismAnalyzer
{
    public const THRESHOLD = 20.0;

    private const MAX_CANDIDATES = 15;

    private const MAX_PREFILTER = 10;

    private const MAX_PASSAGES = 25;

    public function __construct(
        private readonly PhraseSegmenter $segmenter,
        private readonly DocumentSanitizer $sanitizer = new DocumentSanitizer,
    ) {}

    /**
     * Compare a submitted document against every document of the corpus.
     *
     * Two stages keep the analysis fast on a large corpus:
     * 1. a TF-IDF / cosine similarity prefilter ranks the corpus and keeps the
     *    closest theses;
     * 2. only those theses go through the precise shingle comparison, phrase by
     *    phrase.
     *
     * The global score measures how much of the submitted document can be found
     * in the corpus, phrase by phrase. Each source also receives its own score:
     * the share of the submitted document that comes from that single thesis.
     *
     * @param  list<array{id: int|string|null, titre: string, auteur: string|null, annee: string|null, filiere: string|null, text: string}>  $references
     * @return array{
     *     global_score: float,
     *     threshold: float,
     *     is_plagiarism: bool,
     *     reference_documents: int,
     *     prefiltered_documents: int,
     *     submitted_phrases: int,
     *     flagged_phrases: int,
     *     duration_ms: int,
     *     sources: list<array{
     *         id: int|string|null,
     *         titre: string,
     *         auteur: string|null,
     *         annee: string|null,
     *         filiere: string|null,
     *         score: float,
     *         is_flagged: bool,
     *         phrases: int
     *     }>,
     *     passages: list<array{
     *         extrait: string,
     *         source_id: int|string|null,
     *         source_titre: string,
     *         score: float
     *     }>
     * }
     */
    public function analyze(array $references, string $submittedText): array
    {
        $startedAt = microtime(true);

        $submitted = $this->segmenter->segment($this->sanitizer->sanitize($submittedText));

        if ($submitted === []) {
            throw new InvalidArgumentException(
                'Le nouveau mémoire ne contient pas assez de texte exploitable pour être analysé.',
            );
        }

        $references = array_values(array_filter(
            $references,
            fn (array $reference): bool => filled($reference['text'] ?? null),
        ));

        if ($references === []) {
            throw new InvalidArgumentException(
                'Aucun mémoire de référence n’est enregistré : impossible de lancer la comparaison.',
            );
        }

        $referencePhrases = [];

        foreach ($references as $referenceIndex => $reference) {
            $referencePhrases[$referenceIndex] = $this->segmenter->segment(
                $this->sanitizer->sanitize((string) $reference['text']),
            );
        }

        $selected = $this->preselect($submitted, $referencePhrases);

        $bestScores = array_fill(0, count($submitted), 0.0);
        $bestSources = array_fill(0, count($submitted), null);
        $referenceWeighted = array_fill(0, count($references), 0.0);
        $referencePhrasesCount = array_fill(0, count($references), 0);

        foreach ($selected as $referenceIndex) {
            $phrases = $referencePhrases[$referenceIndex];
            $referencePhrasesCount[$referenceIndex] = count($phrases);

            if ($phrases === []) {
                continue;
            }

            $index = $this->buildIndex($phrases);

            foreach ($submitted as $position => $phrase) {
                $score = $this->bestScore($phrase, $phrases, $index);

                $referenceWeighted[$referenceIndex] += $score * $this->weight($phrase);

                if ($score > $bestScores[$position]) {
                    $bestScores[$position] = $score;
                    $bestSources[$position] = $referenceIndex;
                }
            }
        }

        $weightedScore = 0.0;
        $totalWeight = 0.0;
        $flaggedPhrases = 0;

        foreach ($submitted as $position => $phrase) {
            $weight = $this->weight($phrase);

            $weightedScore += $bestScores[$position] * $weight;
            $totalWeight += $weight;

            if ($bestScores[$position] > self::THRESHOLD) {
                $flaggedPhrases++;
            }
        }

        $globalScore = $totalWeight > 0 ? round($weightedScore / $totalWeight, 2) : 0.0;

        $sources = [];

        foreach ($selected as $referenceIndex) {
            $reference = $references[$referenceIndex];
            $score = $totalWeight > 0
                ? round($referenceWeighted[$referenceIndex] / $totalWeight, 2)
                : 0.0;

            if ($score <= 0.0) {
                continue;
            }

            $sources[] = [
                'id' => $reference['id'] ?? null,
                'titre' => (string) ($reference['titre'] ?? 'Mémoire sans titre'),
                'auteur' => $reference['auteur'] ?? null,
                'annee' => $reference['annee'] ?? null,
                'filiere' => $reference['filiere'] ?? null,
                'score' => $score,
                'is_flagged' => $score > self::THRESHOLD,
                'phrases' => $referencePhrasesCount[$referenceIndex],
            ];
        }

        usort($sources, fn (array $left, array $right): int => $right['score'] <=> $left['score']);

        return [
            'global_score' => $globalScore,
            'threshold' => self::THRESHOLD,
            'is_plagiarism' => $globalScore > self::THRESHOLD,
            'reference_documents' => count($references),
            'prefiltered_documents' => count($selected),
            'submitted_phrases' => count($submitted),
            'flagged_phrases' => $flaggedPhrases,
            'duration_ms' => (int) round((microtime(true) - $startedAt) * 1000),
            'sources' => $sources,
            'passages' => $this->passages($submitted, $bestScores, $bestSources, $references),
        ];
    }

    /**
     * Étape rapide : classe le corpus par similarité TF-IDF + cosinus et ne
     * conserve que les mémoires les plus proches pour l'analyse fine.
     *
     * @param  list<array{tokens: list<string>}>  $submitted
     * @param  array<int, list<array{tokens: list<string>}>>  $referencePhrases
     * @return list<int>
     */
    private function preselect(array $submitted, array $referencePhrases): array
    {
        $all = array_keys($referencePhrases);

        if (count($all) <= self::MAX_PREFILTER) {
            return $all;
        }

        $submittedCounts = $this->tokenCounts($submitted);

        if ($submittedCounts === []) {
            return $all;
        }

        $documentFrequency = [];
        $referenceCounts = [];

        foreach ($referencePhrases as $index => $phrases) {
            $counts = $this->tokenCounts($phrases, $submittedCounts);
            $referenceCounts[$index] = $counts;

            foreach (array_keys($counts) as $token) {
                $documentFrequency[$token] = ($documentFrequency[$token] ?? 0) + 1;
            }
        }

        $total = count($referencePhrases);

        $submittedVector = [];

        foreach ($submittedCounts as $token => $count) {
            $submittedVector[$token] = (1 + log($count)) * $this->idf($token, $documentFrequency, $total);
        }

        $submittedNorm = $this->norm($submittedVector);

        if ($submittedNorm === 0.0) {
            return $all;
        }

        $similarities = [];

        foreach ($referenceCounts as $index => $counts) {
            $vector = [];

            foreach ($counts as $token => $count) {
                $vector[$token] = (1 + log($count)) * $this->idf($token, $documentFrequency, $total);
            }

            $norm = $this->norm($vector);

            if ($norm === 0.0) {
                $similarities[$index] = 0.0;

                continue;
            }

            $dot = 0.0;

            foreach ($vector as $token => $value) {
                $dot += $value * $submittedVector[$token];
            }

            $similarities[$index] = $dot / ($norm * $submittedNorm);
        }

        arsort($similarities);

        return array_slice(array_keys($similarities), 0, self::MAX_PREFILTER);
    }

    /**
     * @param  list<array{tokens: list<string>}>  $phrases
     * @param  array<string, int>|null  $restrictTo
     * @return array<string, int>
     */
    private function tokenCounts(array $phrases, ?array $restrictTo = null): array
    {
        $counts = [];

        foreach ($phrases as $phrase) {
            foreach ($phrase['tokens'] as $token) {
                if ($restrictTo !== null && ! isset($restrictTo[$token])) {
                    continue;
                }

                $counts[$token] = ($counts[$token] ?? 0) + 1;
            }
        }

        return $counts;
    }

    /**
     * @param  array<string, int>  $documentFrequency
     */
    private function idf(string $token, array $documentFrequency, int $total): float
    {
        return log(($total + 1) / (($documentFrequency[$token] ?? 0) + 1)) + 1;
    }

    /**
     * @param  array<string, float>  $vector
     */
    private function norm(array $vector): float
    {
        $sum = 0.0;

        foreach ($vector as $value) {
            $sum += $value * $value;
        }

        return sqrt($sum);
    }

    /**
     * @param  list<array{text: string, tokenCount: int}>  $submitted
     * @param  list<float>  $bestScores
     * @param  list<int|null>  $bestSources
     * @param  list<array{id: int|string|null, titre: string}>  $references
     * @return list<array{extrait: string, source_id: int|string|null, source_titre: string, score: float}>
     */
    private function passages(array $submitted, array $bestScores, array $bestSources, array $references): array
    {
        $passages = [];

        foreach ($submitted as $position => $phrase) {
            if ($bestScores[$position] <= self::THRESHOLD) {
                continue;
            }

            $referenceIndex = $bestSources[$position];
            $reference = $referenceIndex !== null ? $references[$referenceIndex] : null;

            $passages[] = [
                'extrait' => Str::limit((string) $phrase['text'], 280),
                'source_id' => $reference['id'] ?? null,
                'source_titre' => (string) ($reference['titre'] ?? ''),
                'score' => round($bestScores[$position], 2),
            ];
        }

        usort($passages, fn (array $left, array $right): int => $right['score'] <=> $left['score']);

        return array_slice($passages, 0, self::MAX_PASSAGES);
    }

    /**
     * @param  array{tokenCount: int}  $phrase
     */
    private function weight(array $phrase): int
    {
        return min($phrase['tokenCount'], 40);
    }

    /**
     * @param  list<array{shingles: list<string>}>  $phrases
     * @return array{postings: array<string, list<int>>, frequency: array<string, int>}
     */
    private function buildIndex(array $phrases): array
    {
        $postings = [];
        $frequency = [];

        foreach ($phrases as $index => $phrase) {
            foreach ($phrase['shingles'] as $shingle) {
                $postings[$shingle][] = $index;
                $frequency[$shingle] = ($frequency[$shingle] ?? 0) + 1;
            }
        }

        return [
            'postings' => $postings,
            'frequency' => $frequency,
        ];
    }

    /**
     * @param  array{shingles: list<string>}  $phrase
     * @param  list<array{normalized: string, tokenSet: array<string, int>, shingleSet: array<string, int>}>  $reference
     * @param  array{postings: array<string, list<int>>, frequency: array<string, int>}  $index
     */
    private function bestScore(array $phrase, array $reference, array $index): float
    {
        $candidates = [];
        $commonShingleLimit = max(30, (int) ceil(count($reference) * 0.15));

        foreach ($phrase['shingles'] as $shingle) {
            if (! isset($index['postings'][$shingle])) {
                continue;
            }

            if (($index['frequency'][$shingle] ?? 0) > $commonShingleLimit) {
                continue;
            }

            foreach ($index['postings'][$shingle] as $referenceIndex) {
                $candidates[$referenceIndex] = ($candidates[$referenceIndex] ?? 0) + 1;
            }
        }

        if ($candidates === []) {
            return 0.0;
        }

        arsort($candidates);
        $candidates = array_slice($candidates, 0, self::MAX_CANDIDATES, true);

        $best = 0.0;

        foreach (array_keys($candidates) as $referenceIndex) {
            $score = $this->score($phrase, $reference[$referenceIndex]);

            if ($score > $best) {
                $best = $score;
            }

            if ($best >= 100.0) {
                break;
            }
        }

        return $best;
    }

    /**
     * @param  array{normalized: string, tokenSet: array<string, int>, shingleSet: array<string, int>}  $left
     * @param  array{normalized: string, tokenSet: array<string, int>, shingleSet: array<string, int>}  $right
     */
    private function score(array $left, array $right): float
    {
        if ($left['normalized'] === $right['normalized']) {
            return 100.0;
        }

        $shingleIntersection = count(array_intersect_key($left['shingleSet'], $right['shingleSet']));
        $shingleUnion = count($left['shingleSet'] + $right['shingleSet']);
        $jaccard = $shingleUnion > 0 ? $shingleIntersection / $shingleUnion : 0.0;

        $tokenIntersection = count(array_intersect_key($left['tokenSet'], $right['tokenSet']));
        $tokenTotal = count($left['tokenSet']) + count($right['tokenSet']);
        $dice = $tokenTotal > 0 ? (2 * $tokenIntersection) / $tokenTotal : 0.0;

        $containment = $shingleIntersection > 0
            ? $shingleIntersection / min(count($left['shingleSet']), count($right['shingleSet']))
            : 0.0;

        $score = max(
            0.75 * $jaccard + 0.25 * $dice,
            0.9 * $containment,
        );

        $leftLength = mb_strlen($left['normalized']);
        $rightLength = mb_strlen($right['normalized']);
        $shortest = min($leftLength, $rightLength);
        $longest = max($leftLength, $rightLength);

        if ($shortest >= 30 && $longest > 0 && $shortest / $longest >= 0.5) {
            $isContained = str_contains($right['normalized'], $left['normalized'])
                || str_contains($left['normalized'], $right['normalized']);

            if ($isContained) {
                $score = max($score, 0.95);
            }
        }

        return round($score * 100, 2);
    }
}
