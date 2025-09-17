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
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Columna ID, clave primaria auto-incremental
            $table->string('nombre'); // Nombre del usuario (ya existe)
            $table->string('email')->unique(); // Email, debe ser único (ya existe)
            $table->timestamp('email_verified_at')->nullable(); // Para verificación de email (ya existe)
            $table->string('password'); // Contraseña (ya existe)

            // ---- Nuevas columnas para nuestro proyecto ----

            // Columna para el documento de identidad
            $table->string('documento_identidad')->unique()->comment('Numero de documento de identidad del usuario'); // Nota: Asegurarse de que el documento sea único para evitar duplicados
            
            // Columna para definir el rol del usuario (administrador, nutricionista, deportista)
            $table->string('rol')->comment('Rol del usuario (administrador, nutricionista, deportista)'); // Nota: Usar strings para los roles

            // Columnas para datos físicos, opcionales al inicio
            $table->float('altura_metros')->nullable()->comment('Altura del deportista en metros'); // Nota: Nullable porque el deportista lo puede llenar después
            $table->float('peso_kilogramos')->nullable()->comment('Peso del deportista en kilogramos'); // Nota: Nullable por la misma razón

            // Columna para fecha de nacimiento, opcional al inicio
            $table->date('fecha_nacimiento')->nullable()->comment('Fecha de nacimiento del usuario'); // Nota: Puede ser util para calcular edad, también nullable

            // --------------------------------------------

            $table->rememberToken(); // Para recordar la sesión (ya existe)
            $table->timestamps(); // created_at y updated_at (ya existe)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};