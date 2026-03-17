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
        Schema::create('depenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lot_id')
                  ->constrained('lots')
                  ->cascadeOnDelete(); // Supprime les dépenses si le lot est supprimé
            $table->string('nom');              // Nom de la dépense (aliment, vaccin, etc.)
            $table->decimal('montant', 12, 2);  // Montant en FCFA
            $table->date('date')->nullable();    // Date de la dépense
            $table->timestamps();               // created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('depenses');
    }
};