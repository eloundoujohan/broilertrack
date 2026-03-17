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
        Schema::table('lots', function (Blueprint $table) {
            // On ajoute uniquement la colonne manquante
            if (!Schema::hasColumn('lots', 'duree_vente')) {
                $table->integer('duree_vente')->default(0)->after('poids_initial');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lots', function (Blueprint $table) {
            if (Schema::hasColumn('lots', 'duree_vente')) {
                $table->dropColumn('duree_vente');
            }
        });
    }
};