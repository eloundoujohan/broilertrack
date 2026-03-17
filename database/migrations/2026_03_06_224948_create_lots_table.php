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
        Schema::create('lots', function (Blueprint $table) {
            $table->id();                              // ID auto-increment
            $table->string('nom');                     // Nom du lot
            $table->string('race');                    // Race des poulets
            $table->integer('nombre');                 // Nombre de poulets
            $table->integer('age_initial')->default(0);   // Âge initial en jours
            $table->float('poids_initial')->nullable();  // Poids moyen initial (optionnel, si déjà élevé)
            $table->float('poids_moyen')->nullable();    // Poids moyen actuel (g), mis à jour automatiquement
            $table->float('prix_unitaire')->nullable();  // Prix d'achat par poulet (FCFA)
            $table->integer('duree_vente')->default(60); // Durée de vente prévue en jours
            $table->date('date_arrivee')->nullable();    // Date d'arrivée du lot
            $table->timestamps();                        // created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lots');
    }
};