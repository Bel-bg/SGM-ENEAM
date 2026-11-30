<?php

use App\Services\Plagiarism\TextExtractor;

test('it throws an exception when the PDF file does not exist', function () {
    $extractor = new TextExtractor;

    expect(fn () => $extractor->extract('/chemin/inexistant/document.pdf'))
        ->toThrow(RuntimeException::class, 'Le fichier PDF est introuvable ou illisible.');
});
