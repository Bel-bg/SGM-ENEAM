<?php

namespace Database\Seeders;

use App\Models\AnneeAcademique;
use Illuminate\Database\Seeder;

class AnneeAcademiqueSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['2025 - 2026', '2024 - 2025', '2023 - 2024'] as $libelle) {
            AnneeAcademique::firstOrCreate(['libelle' => $libelle]);
        }
    }
}
