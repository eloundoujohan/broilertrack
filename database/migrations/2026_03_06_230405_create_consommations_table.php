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
        Schema::create('consommations', function (Blueprint $table) {
            $table->id();                          // id auto-increment
            $table->foreignId('lot_id')            // référence au lot de poulets
                  ->constrained('lots')
                  ->onDelete('cascade');
            $table->foreignId('aliment_id')        // référence à l’aliment consommé
                  ->constrained('aliments')
                  ->onDelete('cascade');
            $table->date('date');                  // date de la consommation
            $table->float('quantite');             // quantité consommée
            $table->float('poids_mesure')->nullable(); // poids mesuré réel du lot (optionnel)
            $table->timestamps();                  // created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consommations');
    }
};