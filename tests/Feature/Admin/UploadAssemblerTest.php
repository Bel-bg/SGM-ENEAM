<?php

use App\Services\Plagiarism\UploadAssembler;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

beforeEach(function () {
    Storage::fake('local');
});

test('it stores and assembles upload chunks properly', function () {
    $assembler = new UploadAssembler;
    $userId = 42;
    $uploadId = (string) Str::uuid();
    $slot = 'submitted';

    // Total content of 2048 bytes (> 1024 minimum)
    $part1 = str_repeat('A', 1024);
    $part2 = str_repeat('B', 1024);

    $assembler->storeChunk($userId, $uploadId, $slot, 0, $part1);
    $assembler->storeChunk($userId, $uploadId, $slot, 1, $part2);

    $assembledPath = $assembler->assemble($userId, $uploadId, $slot, 2);

    expect(file_exists($assembledPath))->toBeTrue();
    expect(file_get_contents($assembledPath))->toBe($part1.$part2);

    $assembler->delete($userId, $uploadId);
    expect(Storage::disk('local')->directoryExists("plagiat-uploads/{$userId}/{$uploadId}"))->toBeFalse();
});

test('it throws an exception when a chunk is missing', function () {
    $assembler = new UploadAssembler;
    $userId = 42;
    $uploadId = (string) Str::uuid();
    $slot = 'submitted';

    $assembler->storeChunk($userId, $uploadId, $slot, 0, str_repeat('A', 1024));

    expect(fn () => $assembler->assemble($userId, $uploadId, $slot, 2))
        ->toThrow(RuntimeException::class, 'Le téléversement est incomplet. Merci de renvoyer le mémoire.');
});

test('it throws an exception when the assembled file is smaller than 1024 bytes', function () {
    $assembler = new UploadAssembler;
    $userId = 42;
    $uploadId = (string) Str::uuid();
    $slot = 'submitted';

    $assembler->storeChunk($userId, $uploadId, $slot, 0, 'trop court');

    expect(fn () => $assembler->assemble($userId, $uploadId, $slot, 1))
        ->toThrow(RuntimeException::class, 'Le fichier PDF envoyé est vide ou corrompu.');
});
