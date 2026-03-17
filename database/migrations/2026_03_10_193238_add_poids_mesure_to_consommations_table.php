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
        Schema::table('consommations', function (Blueprint $table) {
            // Ajoute le champ 'poids_mesure' après 'lot_id', peut être vide
            $table->float('poids_mesure')->after('lot_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consommations', function (Blueprint $table) {
            // Supprime le champ 'poids_mesure' si rollback
            $table->dropColumn('poids_mesure');
        });
    }
};