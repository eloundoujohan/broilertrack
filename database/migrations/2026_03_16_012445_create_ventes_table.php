<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventes', function (Blueprint $table) {
            $table->id(); // clé primaire auto-increment
            $table->foreignId('lot_id')->constrained('lots')->onDelete('cascade'); // clé étrangère vers lots
            $table->integer('nombre_poulets_vendus');
            $table->date('date_vente');
            $table->decimal('poids_reel', 5, 2)->nullable(); // poids en kg
            $table->integer('prix_unitaire'); // prix par poulet
            $table->integer('prix_total'); // calculé = prix_unitaire * nombre
            $table->integer('prix_conseille'); // calculé selon poids et nombre
            $table->timestamps(); // created_at et updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventes');
    }
};