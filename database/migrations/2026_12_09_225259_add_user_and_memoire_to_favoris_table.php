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
        Schema::table('favoris', function (Blueprint $table) {
            if (! Schema::hasColumn('favoris', 'user_id')) {
                $table->foreignId('user_id')->after('id')->constrained('users')->cascadeOnDelete();
            }

            if (! Schema::hasColumn('favoris', 'memoire_id')) {
                $table->foreignId('memoire_id')->after('user_id')->constrained('memoires')->cascadeOnDelete();
            }

            $table->unique(['user_id', 'memoire_id'], 'favoris_user_memoire_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('favoris', function (Blueprint $table) {
            $table->dropUnique('favoris_user_memoire_unique');

            if (Schema::hasColumn('favoris', 'memoire_id')) {
                $table->dropForeign(['memoire_id']);
                $table->dropColumn('memoire_id');
            }

            if (Schema::hasColumn('favoris', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
        });
    }
};
