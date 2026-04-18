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
        Schema::create('trabajador_obras', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('oficio');
            $table->string('telefono');
            $table->enum('estado', ['candidato', 'entrevistado', 'contratado', 'rechazado'])->default('candidato');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trabajador_obras');
    }
};
