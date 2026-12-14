<?php

namespace Database\Seeders;

use App\Models\Filiere;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ChefDepartementSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Création du rôle Chef de département s'il n'existe pas encore
        $roleChef = Role::firstOrCreate(['nom' => 'chef_departement']);

        // 2. Un compte par filière. Le chef ne voit que les mémoires de sa filière.
        $chefs = [
            ['email' => 'chef_dep@eneam.bj', 'prenom' => 'Chef IG', 'filiere' => 'IG'],
            ['email' => 'chef_dep.gfc@eneam.bj', 'prenom' => 'Chef GFC', 'filiere' => 'GFC'],
        ];

        foreach ($chefs as $chef) {
            $chefDepartement = User::updateOrCreate(
                ['email' => $chef['email']],
                [
                    'name' => 'SGM-ENEAM',
                    'prenom' => $chef['prenom'],
                    'filiere_id' => Filiere::where('code', $chef['filiere'])->value('id'),
                    'password' => Hash::make('ChefDep@2026!'),
                    'email_verified_at' => now(),
                    'invitation_token' => null,
                    'matricule' => null,
                ]
            );

            $chefDepartement->roles()->syncWithoutDetaching([$roleChef->id]);
        }
    }
}
