<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_lot')->constrained('lots')->onDelete('cascade');
            $table->integer('nombre_poulets_vendus');
            $table->date('date_vente');
            $table->decimal('poids_reel', 5, 2)->nullable();
            $table->integer('prix_unitaire');
            $table->integer('prix_total');
            $table->integer('prix_conseille');
            $table->timestamps(); // créé created_at et updated_at automatiquement
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventes');
    }
};