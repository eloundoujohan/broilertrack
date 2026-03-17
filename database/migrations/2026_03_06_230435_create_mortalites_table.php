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
        Schema::create('mortalites', function (Blueprint $table) {
            $table->id();                            // id auto-increment
            $table->foreignId('lot_id')              // référence au lot
                  ->constrained('lots')
                  ->onDelete('cascade');
            $table->date('date_deces');             // date du décès
            $table->integer('nombre')->default(1);  // nombre de poulets morts
            $table->string('cause')->nullable();    // cause du décès (facultatif)
            $table->timestamps();                   // created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mortalites');
    }
};