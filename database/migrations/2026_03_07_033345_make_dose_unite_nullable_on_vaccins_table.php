<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vaccins', function (Blueprint $table) {
            $table->float('dose')->nullable()->change();
            $table->string('unite')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('vaccins', function (Blueprint $table) {
            $table->float('dose')->nullable(false)->change();
            $table->string('unite')->nullable(false)->change();
        });
    }
};