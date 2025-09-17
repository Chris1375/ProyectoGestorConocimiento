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
        Schema::create('categorias_imc', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->string('nombre_categoria')->unique(); // Nombre de la categoria (ej: Peso Insuficiente)
            $table->float('imc_min')->nullable(); // Rango minimo de IMC (incluido)
            $table->float('imc_max')->nullable(); // Rango maximo de IMC (incluido)
            // Nota: Si imc_min es null, es hasta imc_max. Si imc_max es null, es desde imc_min.
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorias_imc');
    }
};