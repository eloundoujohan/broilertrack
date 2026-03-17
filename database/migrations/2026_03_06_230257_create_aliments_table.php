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
        Schema::create('aliments', function (Blueprint $table) {
            $table->id();                        // id auto-increment
            $table->string('nom');               // nom de l’aliment
            $table->string('type')->nullable(); // type d’aliment (maïs, pâtée, etc.)
            $table->float('prix_unitaire');      // prix par kg ou unité
            $table->timestamps();                // created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aliments');
    }
};