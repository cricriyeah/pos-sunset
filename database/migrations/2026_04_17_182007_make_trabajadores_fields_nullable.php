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
        Schema::table('trabajador_obras', function (Blueprint $table) {
            $table->string('nombre')->nullable()->change();
            $table->string('oficio')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trabajador_obras', function (Blueprint $table) {
            $table->string('nombre')->nullable(false)->change();
            $table->string('oficio')->nullable(false)->change();
        });
    }
};
