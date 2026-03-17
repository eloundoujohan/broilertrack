<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lots', function (Blueprint $table) {

            if (!Schema::hasColumn('lots', 'prix_unitaire')) {
                $table->decimal('prix_unitaire', 10, 2)->default(0)->after('nombre');
            }

            if (!Schema::hasColumn('lots', 'age_initial')) {
                $table->integer('age_initial')->default(0)->after('prix_unitaire');
            }

            if (!Schema::hasColumn('lots', 'poids_initial')) {
                $table->decimal('poids_initial', 5, 2)->default(0)->after('age_initial');
            }

            if (!Schema::hasColumn('lots', 'duree_vente')) {
                $table->integer('duree_vente')->default(0)->after('poids_initial');
            }

        });
    }

    public function down(): void
    {
        Schema::table('lots', function (Blueprint $table) {
            $table->dropColumn(['prix_unitaire','age_initial','poids_initial','duree_vente']);
        });
    }
};