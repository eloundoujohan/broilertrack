<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consommations', function (Blueprint $table) {
            $table->decimal('prix_unitaire', 10, 2)->after('quantite')->nullable()->comment('Prix unitaire de l’aliment');
        });
    }

    public function down(): void
    {
        Schema::table('consommations', function (Blueprint $table) {
            $table->dropColumn('prix_unitaire');
        });
    }
};