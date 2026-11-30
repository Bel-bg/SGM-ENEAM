<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
        public function up(): void
    {
        Schema::table('memoires', function (Blueprint $table) {
            if (!Schema::hasColumn('memoires', 'titre')) {
                $table->string('titre')->nullable()->after('id');
            }
            if (!Schema::hasColumn('memoires', 'auteur')) {
                $table->string('auteur')->nullable();
            }
            if (!Schema::hasColumn('memoires', 'annee')) {
                $table->string('annee')->nullable();
            }
            if (!Schema::hasColumn('memoires', 'filiere')) {
                $table->string('filiere')->nullable();
            }
            if (!Schema::hasColumn('memoires', 'fichier')) {
                $table->string('fichier')->nullable();
            }
            if (!Schema::hasColumn('memoires', 'texte')) {
                $table->longText('texte')->nullable();
            }
        });
    }


    public function down(): void
    {
        Schema::table('memoires', function (Blueprint $table) {
            $table->dropColumn(['titre', 'auteur', 'annee', 'filiere', 'fichier', 'texte']);
        });
    }
};
