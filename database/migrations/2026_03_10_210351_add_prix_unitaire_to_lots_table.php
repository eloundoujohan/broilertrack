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
            // Ajoute la colonne 'prix_unitaire' après 'nombre', par défaut 0
            $table->decimal('prix_unitaire', 10, 2)->default(0)->after('nombre');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lots', function (Blueprint $table) {
            // Supprime la colonne si rollback
            $table->dropColumn('prix_unitaire');
        });
    }
};