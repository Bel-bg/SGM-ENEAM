<?php

namespace Database\Factories;

use App\Models\Memoire;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Memoire>
 */
class MemoireFactory extends Factory
{
    protected $model = Memoire::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $filieres = [
            'Génie Logiciel & Systèmes d’Information',
            'Informatique de Gestion',
            'Statistiques Appliquées',
            'Finance et Comptabilité',
            'Marketing et Commerce International',
            'Management des Ressources Humaines',
            'Banque et Assurance',
        ];

        return [
            'titre' => fake()->sentence(6),
            'auteur' => fake()->lastName().' '.fake()->firstName(),
            'annee' => (string) fake()->numberBetween(2018, 2026),
            'filiere' => fake()->randomElement($filieres),
            'fichier' => null,
            'texte' => "INTRODUCTION\n"
                .fake()->paragraphs(4, true)."\n\n"
                ."CONCLUSION\n"
                .fake()->paragraphs(2, true),
        ];
    }

    /**
     * Indicate that the memoire has no extracted text.
     */
    public function sansTexte(): static
    {
        return $this->state(fn (array $attributes) => [
            'texte' => null,
        ]);
    }
}
