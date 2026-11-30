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

    private function normalize(string $text): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $text = preg_replace('/[ \t]+/u', ' ', $text) ?? $text;
        $text = preg_replace('/\n{3,}/u', "\n\n", $text) ?? $text;

        return trim($text);
    }
}
