<?php

namespace App\Services\Plagiarism;

use Illuminate\Support\Str;

class PhraseSegmenter
{
    private const SHINGLE_SIZE = 3;

    private const MIN_WORDS = 4;

    private const MIN_LENGTH = 25;

    private const MAX_PHRASE_LENGTH = 500;

    private const MAX_PHRASES = 4000;

    /**
     * Split a document into comparable phrases.
     *
     * @return list<array{
     *     text: string,
     *     normalized: string,
     *     tokens: list<string>,
     *     tokenSet: array<string, int>,
     *     tokenCount: int,
     *     shingles: list<string>,
     *     shingleSet: array<string, int>
     * }>
     */
    public function segment(string $text): array
    {
        $phrases = [];
        $seen = [];

        foreach ($this->split($this->prepare($text)) as $rawPhrase) {
            $phrase = $this->makePhrase($rawPhrase);

            if ($phrase === null || isset($seen[$phrase['normalized']])) {
                continue;
            }

            $seen[$phrase['normalized']] = true;
            $phrases[] = $phrase;

            if (count($phrases) >= self::MAX_PHRASES) {
                break;
            }
        }

        return $phrases;
    }

    private function prepare(string $text): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", $text);

        // Rejoindre les retours à la ligne internes à une phrase (PDF).
        $text = preg_replace('/(?<!\n)\n(?!\n)/u', ' ', $text) ?? $text;

        // Un saut de paragraphe sépare deux phrases.
        $text = preg_replace('/\n{2,}/u', '. ', $text) ?? $text;

        // Recoller les mots coupés par un tiret en fin de ligne.
        $text = preg_replace('/(\p{L})-\s+(\p{Ll})/u', '$1$2', $text) ?? $text;

        // Ignorer les citations : un passage entre guillemets est un emprunt
        // assumé et sourcé, il ne doit pas être compté comme du plagiat.
        $text = preg_replace('/«[^»]{1,600}»/u', ' ', $text) ?? $text;
        $text = preg_replace('/“[^”]{1,600}”/u', ' ', $text) ?? $text;
        $text = preg_replace('/"[^"\n]{1,600}"/u', ' ', $text) ?? $text;

        return preg_replace('/\s+/u', ' ', $text) ?? $text;
    }

    /**
     * @return list<string>
     */
    private function split(string $text): array
    {
        $parts = preg_split('/(?<=[.!?…])\s+/u', $text) ?: [];

        $result = [];

        foreach ($parts as $part) {
            foreach ($this->splitLongPhrase(trim($part)) as $piece) {
                $result[] = $piece;
            }
        }

        return $result;
    }

    /**
     * @return list<string>
     */
    private function splitLongPhrase(string $phrase): array
    {
        if (mb_strlen($phrase) <= self::MAX_PHRASE_LENGTH) {
            return [$phrase];
        }

        $chunks = [];

        while (mb_strlen($phrase) > self::MAX_PHRASE_LENGTH) {
            $window = mb_substr($phrase, 0, self::MAX_PHRASE_LENGTH);
            $cut = mb_strrpos($window, ' ');

            if ($cut === false || $cut < 100) {
                $cut = self::MAX_PHRASE_LENGTH;
            }

            $chunks[] = trim(mb_substr($phrase, 0, $cut));
            $phrase = trim(mb_substr($phrase, $cut));
        }

        if ($phrase !== '') {
            $chunks[] = $phrase;
        }

        return $chunks;
    }

    /**
     * @return array{
     *     text: string,
     *     normalized: string,
     *     tokens: list<string>,
     *     tokenSet: array<string, int>,
     *     tokenCount: int,
     *     shingles: list<string>,
     *     shingleSet: array<string, int>
     * }|null
     */
    private function makePhrase(string $rawPhrase): ?array
    {
        $text = trim(preg_replace('/\s+/u', ' ', $rawPhrase) ?? $rawPhrase);
        $text = trim($text, " \t\n\r\0\x0B.,;:·•-–—");

        if (mb_strlen($text) < self::MIN_LENGTH || ! preg_match('/\p{L}/u', $text)) {
            return null;
        }

        $words = preg_split('/\s+/u', $text) ?: [];

        if (count($words) < self::MIN_WORDS) {
            return null;
        }

        $digits = preg_match_all('/\d/u', $text) ?: 0;

        if ($digits / max(1, mb_strlen($text)) > 0.35) {
            return null;
        }

        $normalized = $this->normalize($text);

        if ($normalized === '') {
            return null;
        }

        $tokens = array_values(array_filter(
            explode(' ', $normalized),
            fn (string $token): bool => mb_strlen($token) > 1 && ! ctype_digit($token),
        ));

        if (count($tokens) < 3) {
            return null;
        }

        $shingles = $this->makeShingles($tokens);

        return [
            'text' => $text,
            'normalized' => $normalized,
            'tokens' => $tokens,
            'tokenSet' => array_flip(array_unique($tokens)),
            'tokenCount' => count($tokens),
            'shingles' => $shingles,
            'shingleSet' => array_flip($shingles),
        ];
    }

    private function normalize(string $text): string
    {
        $normalized = Str::ascii(mb_strtolower($text, 'UTF-8'));
        $normalized = preg_replace('/[^a-z0-9]+/', ' ', $normalized) ?? $normalized;

        return trim(preg_replace('/\s+/', ' ', $normalized) ?? $normalized);
    }

    /**
     * @param  list<string>  $tokens
     * @return list<string>
     */
    private function makeShingles(array $tokens): array
    {
        if (count($tokens) < self::SHINGLE_SIZE) {
            return [implode(' ', $tokens)];
        }

        $shingles = [];

        for ($index = 0; $index <= count($tokens) - self::SHINGLE_SIZE; $index++) {
            $shingles[] = implode(' ', array_slice($tokens, $index, self::SHINGLE_SIZE));
        }

        return array_values(array_unique($shingles));
    }
}
