<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Nota: Migracion para crear la tabla donde Laravel guardara los datos de las sesiones de los usuarios
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Nota: Creamos la tabla 'sessions'
        Schema::create('sessions', function (Blueprint $table) {
            // Columna ID para la sesion, es una string larga generada por Laravel
            $table->string('id')->primary(); // Nota: ID de la sesion, es la clave primaria

            // Referencia opcional al usuario autenticado
            $table->foreignId('user_id')->nullable()->index(); // Nota: Si un usuario esta logueado, guarda su ID (opcional, nullable)

            // Informacion sobre la IP y Agente del usuario
            $table->string('ip_address', 45)->nullable(); // Nota: Direccion IP del usuario
            $table->text('user_agent')->nullable(); // Nota: Informacion del navegador y sistema operativo del usuario

            // Los datos serializados de la sesion
            $table->text('payload'); // Nota: Aqui se guardan todos los datos de la sesion serializados

            // Marca de tiempo de la ultima actividad, usada para limpiar sesiones viejas
            $table->integer('last_activity')->index(); // Nota: Timestamp de la ultima vez que la sesion estuvo activa, se usa para limpiar sesiones expiradas

            // No usamos timestamps 'created_at'/'updated_at' aqui, solo last_activity
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Nota: Si revertimos la migracion, eliminamos la tabla 'sessions'
        Schema::dropIfExists('sessions');
    }
};