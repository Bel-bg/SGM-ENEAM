<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('memoires', function (Blueprint $table) {
            // Relations principales
            $table->foreignId('etudiant_id')->after('id')->constrained('etudiants')->cascadeOnDelete();
            $table->foreignId('filiere_id')->after('etudiant_id')->constrained('filieres')->restrictOnDelete();
            $table->foreignId('annee_academique_id')->after('filiere_id')->constrained('annee_academiques')->restrictOnDelete();

            // Encadreur (soit sélectionné dans la liste, soit saisi manuellement)
            $table->foreignId('encadreur_id')->nullable()->after('annee_academique_id')->constrained('users')->nullOnDelete();
            $table->string('encadreur_nom')->nullable()->after('encadreur_id');

            // Métadonnées du mémoire
            $table->string('titre')->after('encadreur_nom');
            $table->string('mots_cles')->after('titre');
            $table->text('resume')->after('mots_cles');
            $table->string('fichier_pdf')->after('resume');

            // Suivi du circuit de validation et anti-plagiat
            $table->enum('statut', [
                'soumis',
                'en_correction',
                'valide_encadreur',
                'valide_chef_dep',
                'soutenu',
                'archive',
                'rejete'
            ])->default('soumis')->after('fichier_pdf');

            $table->decimal('taux_plagiat', 5, 2)->nullable()->after('statut');
            $table->text('commentaire_rejet')->nullable()->after('taux_plagiat');
            $table->boolean('certifie_original')->default(true)->after('commentaire_rejet');
        });
    }

    public function down(): void
    {
        Schema::table('memoires', function (Blueprint $table) {
            $table->dropForeign(['etudiant_id']);
            $table->dropForeign(['filiere_id']);
            $table->dropForeign(['annee_academique_id']);
            $table->dropForeign(['encadreur_id']);

            $table->dropColumn([
                'etudiant_id',
                'filiere_id',
                'annee_academique_id',
                'encadreur_id',
                'encadreur_nom',
                'titre',
                'mots_cles',
                'resume',
                'fichier_pdf',
                'statut',
                'taux_plagiat',
                'commentaire_rejet',
                'certifie_original',
            ]);
        });
    }
};
