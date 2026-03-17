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
        Schema::create('vaccinations', function (Blueprint $table) {
            $table->id();                            // id auto-increment
            $table->foreignId('lot_id')              // référence au lot
                  ->constrained('lots')
                  ->onDelete('cascade');
            $table->foreignId('vaccin_id')           // référence au vaccin
                  ->constrained('vaccins')
                  ->onDelete('cascade');
            $table->date('date_vaccination');        // date de la vaccination
            $table->float('dose');                   // dose administrée
            $table->string('unite');                 // unité de la dose (ml, g, etc.)
            $table->timestamps();                    // created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vaccinations');
    }
};