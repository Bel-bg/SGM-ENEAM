<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('memoires', function (Blueprint $table) {
            if (!Schema::hasColumn('memoires', 'etudiant_id')) {
                $table->foreignId('etudiant_id')->after('id')->constrained('etudiants')->cascadeOnDelete();
            }
            if (!Schema::hasColumn('memoires', 'filiere_id')) {
                $table->foreignId('filiere_id')->after('etudiant_id')->constrained('filieres')->restrictOnDelete();
            }
            if (!Schema::hasColumn('memoires', 'annee_academique_id')) {
                $table->foreignId('annee_academique_id')->after('filiere_id')->constrained('annee_academiques')->restrictOnDelete();
            }
            if (!Schema::hasColumn('memoires', 'encadreur_id')) {
                $table->foreignId('encadreur_id')->nullable()->after('annee_academique_id')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('memoires', 'encadreur_nom')) {
                $table->string('encadreur_nom')->nullable()->after('encadreur_id');
            }
            if (!Schema::hasColumn('memoires', 'titre')) {
                $table->string('titre')->after('encadreur_nom');
            }
            if (!Schema::hasColumn('memoires', 'mots_cles')) {
                $table->string('mots_cles')->after('titre');
            }
            if (!Schema::hasColumn('memoires', 'resume')) {
                $table->text('resume')->after('mots_cles');
            }
            if (!Schema::hasColumn('memoires', 'fichier_pdf')) {
                $table->string('fichier_pdf')->after('resume');
            }
            if (!Schema::hasColumn('memoires', 'statut')) {
                $table->enum('statut', [
                    'soumis',
                    'en_correction',
                    'valide_encadreur',
                    'valide_chef_dep',
                    'soutenu',
                    'archive',
                    'rejete'
                ])->default('soumis')->after('fichier_pdf');
            }
            if (!Schema::hasColumn('memoires', 'taux_plagiat')) {
                $table->decimal('taux_plagiat', 5, 2)->nullable()->after('statut');
            }
            if (!Schema::hasColumn('memoires', 'commentaire_rejet')) {
                $table->text('commentaire_rejet')->nullable()->after('taux_plagiat');
            }
            if (!Schema::hasColumn('memoires', 'certifie_original')) {
                $table->boolean('certifie_original')->default(true)->after('commentaire_rejet');
            }
        });
    }

    public function down(): void
    {
        Schema::table('memoires', function (Blueprint $table) {
            if (Schema::hasColumn('memoires', 'etudiant_id')) {
                $table->dropForeign(['etudiant_id']);
            }
            if (Schema::hasColumn('memoires', 'filiere_id')) {
                $table->dropForeign(['filiere_id']);
            }
            if (Schema::hasColumn('memoires', 'annee_academique_id')) {
                $table->dropForeign(['annee_academique_id']);
            }
            if (Schema::hasColumn('memoires', 'encadreur_id')) {
                $table->dropForeign(['encadreur_id']);
            }

            $columns = [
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
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('memoires', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
