<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BibliothecaireSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Création du rôle Bibliothécaire s'il n'existe pas encore
        $roleBibliothecaire = Role::firstOrCreate(['nom' => 'bibliothecaire']);

        // 2. Création ou mise à jour du compte Bibliothécaire
        $bibliothecaire = User::updateOrCreate(
            ['email' => 'biblio@eneam.bj'],
            [
                'name' => 'SGM-ENEAM',
                'prenom' => 'Bibliothécaire',
                'password' => Hash::make('Biblio@2026!'),
                'email_verified_at' => now(),
                'invitation_token' => null,
                'matricule' => null,
            ]
        );

        // 3. Attribution du rôle sans doublon
        $bibliothecaire->roles()->syncWithoutDetaching([$roleBibliothecaire->id]);
    }
}
