<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aliments', function (Blueprint $table) {
            $table->float('quantite')->default(0); // ou nullable() si tu veux
        });
    }

    public function down(): void
    {
        Schema::table('aliments', function (Blueprint $table) {
            $table->dropColumn('quantite');
        });
    }
};