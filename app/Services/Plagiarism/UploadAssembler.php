<?php

namespace App\Services\Plagiarism;

use Illuminate\Support\Facades\Storage;
use RuntimeException;

class UploadAssembler
{
    public const MAX_UPLOAD_BYTES = 60 * 1024 * 1024;

    public const CHUNK_MAX_BYTES = 2 * 1024 * 1024;

    public function storeChunk(int $userId, string $uploadId, string $slot, int $index, string $contents): void
    {
        Storage::disk('local')->put(
            $this->directory($userId, $uploadId, $slot).'/'.$this->chunkName($index),
            $contents,
        );
    }

    public function assemble(int $userId, string $uploadId, string $slot, int $total): string
    {
        $disk = Storage::disk('local');
        $directory = $this->directory($userId, $uploadId, $slot);
        $target = "plagiat-uploads/{$userId}/{$uploadId}/{$slot}.pdf";

        $disk->makeDirectory("plagiat-uploads/{$userId}/{$uploadId}");

        $handle = fopen($disk->path($target), 'wb');

        if ($handle === false) {
            throw new RuntimeException('Impossible de reconstituer le fichier PDF.');
        }

        try {
            for ($index = 0; $index < $total; $index++) {
                $partPath = $disk->path($directory.'/'.$this->chunkName($index));

                if (! is_file($partPath)) {
                    throw new RuntimeException(
                        'Le téléversement est incomplet. Merci de renvoyer le mémoire.',
                    );
                }

                $part = fopen($partPath, 'rb');

                if ($part === false) {
                    throw new RuntimeException('Impossible de lire un fragment du fichier PDF.');
                }

                stream_copy_to_stream($part, $handle);
                fclose($part);
            }
        } finally {
            fclose($handle);
        }

        $size = $disk->size($target);

        if ($size < 1024) {
            throw new RuntimeException('Le fichier PDF envoyé est vide ou corrompu.');
        }

        if ($size > self::MAX_UPLOAD_BYTES) {
            throw new RuntimeException('Le fichier PDF dépasse la taille maximale autorisée (60 Mo).');
        }

        return $disk->path($target);
    }

    public function delete(int $userId, string $uploadId): void
    {
        Storage::disk('local')->deleteDirectory("plagiat-uploads/{$userId}/{$uploadId}");
    }

    public function cleanupStale(int $userId, int $hours = 6): void
    {
        $disk = Storage::disk('local');
        $root = "plagiat-uploads/{$userId}";

        if (! $disk->directoryExists($root)) {
            return;
        }

        $expiration = now()->subHours($hours)->getTimestamp();

        foreach ($disk->directories($root) as $directory) {
            if ($disk->lastModified($directory) < $expiration) {
                $disk->deleteDirectory($directory);
            }
        }
    }

    private function directory(int $userId, string $uploadId, string $slot): string
    {
        return "plagiat-uploads/{$userId}/{$uploadId}/{$slot}";
    }

    private function chunkName(int $index): string
    {
        return str_pad((string) $index, 4, '0', STR_PAD_LEFT).'.part';
    }
}
