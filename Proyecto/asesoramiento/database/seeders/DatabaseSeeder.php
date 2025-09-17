<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Asegurate que este importado si lo necesitas
use Illuminate\Support\Facades\Hash; // Asegurate que este importado si lo necesitas
use Illuminate\Support\Str; // Asegurate que este importado si lo necesitas


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Llama a los Seeders que quieres ejecutar
        $this->call([
            CategoriaImcSeeder::class, // Llama al Seeder de Categorias IMC
            DietaSeeder::class, // Llama al Seeder de Dietas
            // TODO: Si creas un UserSeeder para usuarios iniciales (admin, nutri, deportista), llamalo aqui tambien
            // UserSeeder::class,

            // Opcional: Puedes crear usuarios de prueba aqui si no usas UserSeeder
            // \App\Models\User::factory()->create([ 'nombre' => 'Admin Test', 'documento_identidad' => '111', 'email' => 'admin@test.com', 'rol' => 'administrador' ]);
            // \App\Models\User::factory()->create([ 'nombre' => 'Nutri Test', 'documento_identidad' => '222', 'email' => 'nutri@test.com', 'rol' => 'nutricionista' ]);
            // \App\Models\User::factory()->create([ 'nombre' => 'Deportista Test', 'documento_identidad' => '333', 'email' => 'deportista@test.com', 'rol' => 'deportista' ]);

        ]);

        // Nota: Puedes añadir usuarios de prueba aqui directamente si no haces UserSeeder
        /*
        DB::table('users')->insert([
            'nombre' => 'Admin User',
            'documento_identidad' => '123456789',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'), // Contraseña hasheada!
            'rol' => 'administrador',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
         DB::table('users')->insert([
            'nombre' => 'Nutri User',
            'documento_identidad' => '987654321',
            'email' => 'nutri@example.com',
            'password' => Hash::make('password'), // Contraseña hasheada!
            'rol' => 'nutricionista',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
         DB::table('users')->insert([
            'nombre' => 'Deportista User',
            'documento_identidad' => '1122334455',
            'email' => 'deportista@example.com',
            'password' => Hash::make('password'), // Contraseña hasheada!
            'rol' => 'deportista',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        */
    }
}