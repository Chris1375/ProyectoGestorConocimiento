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
        Schema::create('dietas', function (Blueprint $table) {
            $table->id(); // ID de la dieta
            
            // Categoría a la que aplica esta dieta (ej: peso_insuficiente, peso_ideal, sobrepeso)
            $table->string('categoria')->comment('Categoria IMC a la que pertenece la dieta'); // Nota: Coincide con los nombres de las categorias IMC
            
            // Descripción detallada de la dieta
            $table->text('descripcion_dieta')->comment('Detalle completo del plan de dieta'); // Nota: Usar text para almacenar texto largo

            // Quién creó o modificó esta dieta (referencia al nutricionista o admin)
            $table->unsignedBigInteger('creado_por_id')->nullable()->comment('Usuario (Nutricionista/Admin) que creo/modifico la dieta'); // Nota: Clave foranea a la tabla users, nullable si una dieta es "por defecto" o agregada por seeder inicial
            
            // Definir la clave foránea hacia la tabla users
            $table->foreign('creado_por_id')->references('id')->on('users')->onDelete('set null'); // Nota: Si el usuario que creo la dieta es eliminado, poner este campo a null

            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dietas');
    }
};