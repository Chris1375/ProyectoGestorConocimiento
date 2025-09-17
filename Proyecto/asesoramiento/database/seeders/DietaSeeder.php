<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Necesitamos la Facade DB para insertar datos

class DietaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiar la tabla antes de insertar si ya tuviera datos
        // DB::table('dietas')->truncate(); // Opcional si no quieres duplicar, pero migrate:refresh ya borra

        // Obtener un ID de usuario existente con rol nutricionista (si quieres asignar un creador)
        // $nutricionista = \App\Models\User::where('rol', 'nutricionista')->first();
        // $nutricionistaId = $nutricionista ? $nutricionista->id : null; // Usa el ID si se encuentra, sino null

        // Insertar los datos detallados de las dietas
        DB::table('dietas')->insert([
            // --- PESO INSUFICIENTE ---
            [
                'categoria' => 'Peso Insuficiente', // ¡Este valor debe coincidir con la categoria en categorias_imc!
                'descripcion_dieta' => "1. Dieta Energética Balanceada\nDescripción: Rica en carbohidratos complejos, proteínas y grasas saludables para aumentar peso de manera saludable.\nFrecuencia: 6 comidas al día (3 principales y 3 snacks) cada 2-3 horas.\nEjemplos de comidas:\nDesayuno: Avena cocida con leche entera, plátano, 2 cucharadas de mantequilla de maní y miel.\nAlmuerzo: Pasta integral con salsa de carne, queso rallado, ensalada con aguacate y aderezo de aceite de oliva.\nCena: Salmón al horno con papas asadas, vegetales salteados en mantequilla y postre de yogur griego con frutas.",
                'creado_por_id' => null, // Usa $nutricionistaId si lo obtuviste arriba
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Peso Insuficiente',
                'descripcion_dieta' => "2. Dieta Hipercalórica Nutritiva\nDescripción: Enfocada en alimentos densos en calorías pero nutritivos.\nFrecuencia: 5-6 comidas diarias, intervalos de 2.5-3 horas.\nEjemplos de comidas:\nDesayuno: Batido con leche entera, plátano, fresa, avena, 1 cucharada de aceite de coco y miel.\nAlmuerzo: Arroz con pollo, frijoles, aguacate, queso fresco y jugo de frutas natural.\nCena: Carne de res con puré de papas con mantequilla, brócoli, pan integral con queso y postre de flan.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Peso Insuficiente',
                'descripcion_dieta' => "3. Dieta de Ganancia Muscular\nDescripción: Alta en proteínas y carbohidratos para favorecer desarrollo muscular.\nFrecuencia: 5 comidas diarias con batido proteico post-entrenamiento.\nEjemplos de comidas:\nDesayuno: 4 huevos revueltos, tostadas de pan integral con aguacate, queso y jugo de naranja.\nAlmuerzo: Pechuga de pollo a la parrilla (200g), arroz integral (1 taza), verduras al vapor y batata asada.\nCena: Filete de atún (200g), pasta integral con salsa de tomate, ensalada mixta y yogur griego con frutos secos.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Peso Insuficiente',
                'descripcion_dieta' => "4. Dieta Mediterránea Modificada\nDescripción: Basada en dieta mediterránea con porciones más grandes.\nFrecuencia: 3 comidas principales abundantes y 2-3 meriendas.\nEjemplos de comidas:\nDesayuno: Yogur griego con granola, nueces, miel, frutas variadas y 2 rebanadas de pan integral con aceite de oliva.\nAlmuerzo: Pescado blanco (dorada o lubina) con patatas, ensalada griega abundante con queso feta y aceitunas.\nCena: Pasta con mariscos, pimientos asados con queso de cabra, pan con aceite y postre de higos con miel.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Peso Insuficiente',
                'descripcion_dieta' => "5. Dieta de Nutrición Completa\nDescripción: Equilibrada con énfasis en nutrientes esenciales.\nFrecuencia: Comidas cada 3 horas, incluyendo snack nocturno.\nEjemplos de comidas:\nDesayuno: Smoothie bowl con plátano, fresas, espinacas, leche de almendras, proteína en polvo y toppings de granola y semillas.\nAlmuerzo: Quinoa con pollo, vegetales salteados, aguacate y semillas de calabaza.\nCena: Salmón con salsa de eneldo, patatas asadas con romero, espárragos y batido de plátano con leche y canela antes de dormir.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],

            // --- PESO NORMAL/IDEAL ---
            [
                'categoria' => 'Peso Normal/Ideal', // ¡Este valor debe coincidir con la categoria en categorias_imc!
                'descripcion_dieta' => "1. Dieta de Mantenimiento Equilibrada\nDescripción: Proporciona nutrientes necesarios para mantener el peso.\nFrecuencia: 3 comidas principales y 1-2 meriendas ligeras.\nEjemplos de comidas:\nDesayuno: Tostada de pan integral con huevo, tomate y aguacate, acompañado de un vaso de leche desnatada.\nAlmuerzo: Ensalada de lentejas con tomate, pepino, cebolla, atún y aceite de oliva.\nCena: Pollo a la plancha con verduras al vapor (brócoli, zanahoria) y arroz integral.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Peso Normal/Ideal',
                'descripcion_dieta' => "2. Dieta Mediterránea Clásica\nDescripción: Rica en frutas, verduras, aceite de oliva, pescado y cereales.\nFrecuencia: 3 comidas principales con estructura tradicional y una merienda.\nEjemplos de comidas:\nDesayuno: Yogur natural con miel, nueces y frutas de temporada.\nAlmuerzo: Ensalada de tomate con queso feta, aceitunas negras, pepino y aceite de oliva, acompañada de pan integral.\nCena: Pescado blanco (merluza o bacalao) al horno con patatas, tomate y cebolla.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Peso Normal/Ideal',
                'descripcion_dieta' => "3. Dieta Flexitariana\nDescripción: Principalmente vegetariana con ocasional proteína animal.\nFrecuencia: 3 comidas diarias con horarios regulares.\nEjemplos de comidas:\nDesayuno: Tostada de pan integral con hummus, tomate y semillas de chía, acompañado de té verde.\nAlmuerzo: Bowl de quinoa con garbanzos, aguacate, tomate, pepino y aliño de limón.\nCena: Dos veces por semana pescado (salmón o trucha), resto de días tofu o tempeh con verduras y arroz integral.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Peso Normal/Ideal',
                'descripcion_dieta' => "4. Dieta de Rendimiento Atlético\nDescripción: Diseñada para optimizar energía para actividad física.\nFrecuencia: 3 comidas principales y 2 snacks alrededor del entrenamiento.\nEjemplos de comidas:\nDesayuno: Avena con leche, plátano, canela y una cucharada de semillas de lino.\nAlmuerzo: Pechuga de pollo, batata asada, ensalada verde y una fruta.\nCena: Pasta integral con salmón, brócoli y un poco de queso rallado.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Peso Normal/Ideal',
                'descripcion_dieta' => "5. Dieta de Alimentación Consciente\nDescripción: Enfocada en escuchar señales de hambre y saciedad.\nFrecuencia: Comidas regulares cada 4-5 horas según hambre real.\nEjemplos de comidas:\nDesayuno: Porción moderada de tortilla de espinacas con champiñones y una rebanada de pan integral.\nAlmuerzo: Ensalada completa con proteína (pollo o atún), aguacate, variedad de vegetales y aliño ligero.\nCena: Porción controlada de pescado blanco, verduras al vapor y un poco de arroz integral.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],

            // --- SOBREPESO ---
            [
                'categoria' => 'Sobrepeso', // ¡Este valor debe coincidir!
                'descripcion_dieta' => "1. Dieta de Déficit Calórico Moderado\nDescripción: Reduce calorías manteniendo nutrientes esenciales.\nFrecuencia: 3 comidas estructuradas y 1 merienda, intervalos de 4-5 horas.\nEjemplos de comidas:\nDesayuno: Tortilla de claras con espinacas y champiñones, una rebanada de pan integral.\nAlmuerzo: Ensalada de pechuga de pollo a la plancha (120g), verduras variadas y 3 cucharadas de quinoa.\nCena: Merluza al horno con calabacín, berenjena y tomate asados.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Sobrepeso',
                'descripcion_dieta' => "2. Dieta Baja en Carbohidratos\nDescripción: Reduce carbohidratos refinados aumentando proteínas y grasas saludables.\nFrecuencia: 3 comidas diarias sin snacks, respetando ayunos de 5 horas.\nEjemplos de comidas:\nDesayuno: Huevos revueltos con aguacate y tomate, sin pan.\nAlmuerzo: Ensalada grande con atún, aceitunas, huevo duro y aceite de oliva (sin patatas, arroz ni pasta).\nCena: Filete de ternera con espárragos y champiñones salteados.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Sobrepeso',
                'descripcion_dieta' => "3. Dieta DASH Adaptada\nDescripción: Controla presión arterial y favorece pérdida de peso.\nFrecuencia: 3 comidas principales y 2 pequeñas meriendas, cada 3-4 horas.\nEjemplos de comidas:\nDesayuno: Avena con leche desnatada, canela y manzana (sin azúcar añadido).\nAlmuerzo: Sopa de verduras sin sal y pechuga de pavo a la plancha con ensalada verde.\nCena: Pescado blanco al vapor con verduras y una pequeña porción de arroz integral.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Sobrepeso',
                'descripcion_dieta' => "4. Dieta de Índice Glucémico Bajo\nDescripción: Prioriza alimentos que no elevan rápidamente azúcar en sangre.\nFrecuencia: 3 comidas y 1 snack, con 4-5 horas entre comidas principales.\nEjemplos de comidas:\nDesayuno: Yogur natural sin azúcar con fresas, arándanos y nueces.\nAlmuerzo: Lentejas con verduras y una pequeña porción de carne de pavo.\nCena: Tortilla de verduras con ensalada verde y tomate.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Sobrepeso',
                'descripcion_dieta' => "5. Dieta de Volumen Controlado\nDescripción: Énfasis en alimentos de baja densidad calórica que generan saciedad.\nFrecuencia: 3 comidas principales y un snack ligero, horarios cada 4 horas.\nEjemplos de comidas:\nDesayuno: Porridge de avena con leche desnatada y manzana, sin edulcorantes.\nAlmuerzo: Gran plato de verduras al vapor con 100g de pechuga de pollo y 2 cucharadas de aceite de oliva.\nCena: Sopa de verduras y tortilla de 1 huevo entero con 2 claras y espinacas.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],

            // --- OBESIDAD ---
             [
                'categoria' => 'Obesidad', // ¡Este valor debe coincidir!
                'descripcion_dieta' => "1. Dieta de Restricción Calórica Supervisada\nDescripción: Reduce significativamente calorías bajo supervisión médica.\nFrecuencia: 3 comidas al día estructuradas, evitando comer entre comidas.\nEjemplos de comidas:\nDesayuno: Clara de huevo revuelta con espinacas y tomate, sin pan ni aceite.\nAlmuerzo: 120g de pechuga de pollo a la plancha con ensalada grande de hojas verdes, tomate y pepino (sin aceite, con limón).\nCena: 120g de pescado blanco cocido al vapor con brócoli y calabacín.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Obesidad',
                'descripcion_dieta' => "2. Dieta Cetogénica Modificada\nDescripción: Muy baja en carbohidratos para favorecer la cetosis.\nFrecuencia: 2-3 comidas diarias, posiblemente con ayuno intermitente 16:8.\nEjemplos de comidas:\nDesayuno: Omitido por ayuno intermitente o huevos revueltos con aguacate y bacon.\nAlmuerzo: Salmón a la plancha con mantequilla, espárragos y champiñones salteados.\nCena: Filete de ternera con ensalada de rúcula, nueces y aceite de oliva.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Obesidad',
                'descripcion_dieta' => "3. Dieta Antiinflamatoria\nDescripción: Elimina procesados y prioriza alimentos antiinflamatorios.\nFrecuencia: 3 comidas diarias con 5 horas entre cada comida.\nEjemplos de comidas:\nDesayuno: Batido de espinacas, piña, jengibre fresco y proteína vegetal.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Obesidad',
                'descripcion_dieta' => "4. Dieta de Alta Proteína y Baja Caloría\nDescripción: Enfatiza proteínas magras para preservar masa muscular.\nFrecuencia: 4-5 comidas pequeñas distribuidas cada 3 horas.\nEjemplos de comidas:\nDesayuno: Claras de huevo con espinacas y un kiwi.\nAlmuerzo: Pechuga de pollo a la plancha (150g) con ensalada grande de hojas verdes.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'categoria' => 'Obesidad',
                'descripcion_dieta' => "5. Dieta de Reemplazo Parcial de Comidas\nDescripción: Sustituye algunas comidas con opciones controladas en calorías.\nFrecuencia: 2 comidas reales y 1-2 reemplazos programados cada 4 horas.\nEjemplos de comidas:\nDesayuno: Batido nutricional completo comercial bajo en calorías.\nAlmuerzo: Ensalada de pollo (100g) con verduras variadas y aliño ligero.\nCena: Batido nutricional completo comercial o sopa de verduras con 100g de pescado blanco.",
                'creado_por_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // Nota: Puedes obtener el ID de un nutricionista real si tienes uno y asignarlo a creado_por_id
        // $nutricionista = \App\Models\User::where('rol', 'nutricionista')->first();
        // Si encuentras uno, actualiza las dietas creadas_por_id:
        // if ($nutricionista) {
        //      DB::table('dietas')->update(['creado_por_id' => $nutricionista->id]);
        // }
    }
}