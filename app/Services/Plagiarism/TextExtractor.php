<?php

namespace App\Services\Plagiarism;

use RuntimeException;
use Smalot\PdfParser\Parser;
use Throwable;

class TextExtractor
{
    /**
     * Extract the raw text from a PDF file.
     *
     * @throws RuntimeException when the PDF cannot be read or has no text layer.
     */
    public function extract(string $path): string
    {
        if (! is_file($path)) {
            throw new RuntimeException('Le fichier PDF est introuvable ou illisible.');
        }

                $text = '';

        try {
            $pdf = (new Parser)->parseFile($path);
            $text = $pdf->getText();
        } catch (Throwable $exception) {
            // Fallback robuste via pdftotext (poppler-utils) sur Ubuntu
            $escapedPath = escapeshellarg($path);
            $output = shell_exec("pdftotext -enc UTF-8 {$escapedPath} - 2>/dev/null");

            if (is_string($output) && trim($output) !== '') {
                $text = $output;
            } else {
                throw new RuntimeException(
                    'Impossible de lire ce PDF. Vérifie qu’il n’est pas protégé par un mot de passe ou scanné en image.',
                    0,
                    $exception,
                );
            }
        }

        $text = $this->normalize($text);


        if (mb_strlen($text) < 100) {
            throw new RuntimeException(
                'Aucun texte exploitable n’a été trouvé dans ce PDF. Il s’agit probablement d’un document scanné (image) : il faudrait d’abord lui appliquer une reconnaissance de texte (OCR).',
            );
        }

        return $text;
    }

    /**
     * Extract text from the first N pages of a PDF file (used for Résumé detection).
     *
     * @throws RuntimeException when the PDF cannot be read or has no extractable text in those pages.
     */
    public function extractFirstPages(string $path, int $maxPages = 10): string
    {
        if (! is_file($path)) {
            throw new RuntimeException('Le fichier PDF est introuvable ou illisible.');
        }

        $maxPages = max(1, $maxPages);
        $text = '';

        try {
            $pdf = (new Parser)->parseFile($path);
            $pages = array_slice($pdf->getPages(), 0, $maxPages);
            $chunks = [];

            foreach ($pages as $index => $page) {
                $pageText = trim((string) $page->getText());
                if ($pageText !== '') {
                    $chunks[] = '--- Page '.($index + 1)." ---\n".$pageText;
                }
            }

            $text = implode("\n\n", $chunks);
        } catch (Throwable $exception) {
            $text = $this->extractFirstPagesViaPdftotext($path, $maxPages, $exception);
        }

        $text = $this->normalize($text);

        if (mb_strlen($text) < 30) {
            $fallback = $this->normalize($this->extractFirstPagesViaPdftotext($path, $maxPages));
            if (mb_strlen($fallback) >= 30) {
                return $fallback;
            }

            throw new RuntimeException(
                'Aucun texte exploitable n’a été trouvé dans les '.$maxPages.' premières pages de ce PDF (document scanné sans couche texte ou fichier illisible). Impossible d’en extraire le résumé.',
            );
        }

        return $text;
    }

    private function extractFirstPagesViaPdftotext(string $path, int $maxPages, ?Throwable $previous = null): string
    {
        $escapedPath = escapeshellarg($path);
        $output = shell_exec("pdftotext -f 1 -l {$maxPages} -enc UTF-8 {$escapedPath} - 2>/dev/null");

        if (is_string($output) && trim($output) !== '') {
            return $output;
        }

        if ($previous !== null) {
            throw new RuntimeException(
                'Impossible de lire les '.$maxPages.' premières pages de ce PDF.',
                0,
                $previous,
            );
        }

        return '';
    }

    private function normalize(string $text): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $text = preg_replace('/[ \t]+/u', ' ', $text) ?? $text;
        $text = preg_replace('/\n{3,}/u', "\n\n", $text) ?? $text;

        return trim($text);
    }
}
