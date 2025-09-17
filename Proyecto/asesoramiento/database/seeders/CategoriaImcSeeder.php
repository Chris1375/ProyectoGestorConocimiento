<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Necesitamos la Facade DB para insertar datos
use App\Models\CategoriaImc; // Importar el modelo CategoriaImc (opcional si usas DB::table)


class CategoriaImcSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiar la tabla antes de insertar si ya tuviera datos
        // DB::table('categorias_imc')->truncate(); // Opcional si no quieres duplicar, pero migrate:refresh ya borra

        // Insertar los datos de las categorias IMC
        // ¡Asegurate que los nombres de categoria coincidan EXACTAMENTE con la logica del controlador y las dietas!
        DB::table('categorias_imc')->insert([
            ['nombre_categoria' => 'Peso Insuficiente', 'imc_min' => null, 'imc_max' => 18.4, 'created_at' => now(), 'updated_at' => now()],
            ['nombre_categoria' => 'Peso Normal/Ideal', 'imc_min' => 18.5, 'imc_max' => 24.9, 'created_at' => now(), 'updated_at' => now()],
            ['nombre_categoria' => 'Sobrepeso', 'imc_min' => 25.0, 'imc_max' => 29.9, 'created_at' => now(), 'updated_at' => now()],
            ['nombre_categoria' => 'Obesidad', 'imc_min' => 30.0, 'imc_max' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Nota: Usamos DB::table('nombre_tabla')->insert([...]) para insertar datos directamente.
        // now() es un helper de Laravel para la fecha/hora actual.
    }
}