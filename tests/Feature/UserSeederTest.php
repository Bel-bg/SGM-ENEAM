<?php

use App\Models\User;
use Database\Seeders\UserSeeder;

test('the demo accounts are not seeded outside the local environment', function () {
    expect(app()->environment())->not->toBe('local');

    $this->seed(UserSeeder::class);

    expect(User::query()->whereIn('email', [
        'admin@eneam.bj',
        'chef_dep@eneam.bj',
        'biblio@eneam.bj',
        'etudiant@eneam.bj',
    ])->exists())->toBeFalse();
});
