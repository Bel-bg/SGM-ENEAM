<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('memoires', function (Blueprint $table) {
            if (Schema::hasColumn('memoires', 'etudiant_id')) {
                $table->unsignedBigInteger('etudiant_id')->nullable()->change();
            }
            if (Schema::hasColumn('memoires', 'filiere_id')) {
                $table->unsignedBigInteger('filiere_id')->nullable()->change();
            }
            if (Schema::hasColumn('memoires', 'annee_academique_id')) {
                $table->unsignedBigInteger('annee_academique_id')->nullable()->change();
            }
            if (Schema::hasColumn('memoires', 'mots_cles')) {
                $table->string('mots_cles')->nullable()->change();
            }
            if (Schema::hasColumn('memoires', 'resume')) {
                $table->text('resume')->nullable()->change();
            }
            if (Schema::hasColumn('memoires', 'fichier_pdf')) {
                $table->string('fichier_pdf')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Conservé nullable pour préserver l'intégrité des archives importées.
    }
};
