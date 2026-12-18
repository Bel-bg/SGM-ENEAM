<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            FiliereSeeder::class,
            AnneeAcademiqueSeeder::class,
            AdminSeeder::class,
            UserSeeder::class,
            BibliothecaireSeeder::class,
            ChefDepartementSeeder::class,
            EtudiantSeeder::class,
            MemoireSeeder::class,
        ]);
    }
}
