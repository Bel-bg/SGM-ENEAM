<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('memoires', function (Blueprint $table) {
            $table->string('titre')->nullable()->after('id');
            $table->string('auteur')->nullable()->after('titre');
            $table->string('annee')->nullable()->after('auteur');
            $table->string('filiere')->nullable()->after('annee');
            $table->string('fichier')->nullable()->after('filiere');
            $table->longText('texte')->nullable()->after('fichier');
        });
    }

    public function down(): void
    {
        Schema::table('memoires', function (Blueprint $table) {
            $table->dropColumn(['titre', 'auteur', 'annee', 'filiere', 'fichier', 'texte']);
        });
    }
};
