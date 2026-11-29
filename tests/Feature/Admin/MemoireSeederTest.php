<?php

use App\Models\Memoire;
use Database\Seeders\MemoireSeeder;

test('the memoire seeder populates the corpus with reference documents', function () {
    $this->seed(MemoireSeeder::class);

    expect(Memoire::query()->whereNotNull('texte')->count())->toBeGreaterThanOrEqual(5);

    $premier = Memoire::query()->first();
    expect($premier)->not->toBeNull()
        ->and($premier->estExploitable())->toBeTrue()
        ->and($premier->titre)->not->toBeEmpty();
});
