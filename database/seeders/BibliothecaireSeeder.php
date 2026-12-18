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
        
        $roleBibliothecaire = Role::firstOrCreate(['nom' => 'bibliothecaire']);

        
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
