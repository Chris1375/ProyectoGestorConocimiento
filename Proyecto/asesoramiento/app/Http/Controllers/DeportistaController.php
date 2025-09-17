<?php

namespace App\Http\Controllers; // Nota: Asegurarse que el namespace sea correcto

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Para acceder al usuario autenticado
use App\Models\User; // Importar el modelo User
use App\Models\Dieta; // Importar el modelo Dieta - ¡Lo necesitamos para buscar dietas!
use App\Models\CategoriaImc; // Importar el modelo CategoriaImc (opcional, si lo usas para obtener rangos)
use Illuminate\Validation\Rule; // Para validacion Rule::unique, Rule::in
use Illuminate\Support\Facades\Validator; // Para validar datos de entrada


// Nota: Controlador para manejar las funcionalidades del rol Deportista
class DeportistaController extends Controller
{
    // Nota: Muestra la pagina del menu del deportista
    public function mostrarMenuDeportista()
    {
        // Nota: Obtenemos el usuario autenticado
        $usuario_deportista = Auth::user();
        // Nota: Retornar la vista deportista/menu.blade.php
        return view('deportista.menu', ['usuario' => $usuario_deportista]);
    }

    // --- Metodos para la pagina "Calculadora" ---
    // Nota: Muestra el formulario de la Calculadora IMC
    public function mostrarCalculadora()
    {
        // Nota: Obtenemos el usuario autenticado para mostrar sus datos (si existen) en el formulario
        $usuario_deportista = Auth::user();
        // Nota: Retornamos la vista de la calculadora. Se espera en resources/views/deportista/calculadora.blade.php
        // Pasamos el usuario logueado a la vista
        return view('deportista.calculadora', ['usuario' => $usuario_deportista]);
    }

    // Nota: Procesa el formulario de la Calculadora, calcula el IMC y muestra resultados basicos
    public function calcularImcYDieta(Request $request)
    {
        // Nota: Validar que se enviaron altura y peso y que son numeros positivos
         $validador = Validator::make($request->all(), [
             'altura_metros' => 'required|numeric|gt:0', // Mayor que 0
             'peso_kilogramos' => 'required|numeric|gt:0', // Mayor que 0
         ]);

         // Nota: Si la validacion falla, redirigimos de vuelta con los errores y los datos antiguos
         if ($validador->fails()) {
             // Aqui SÍ usamos ->withInput() porque es una redireccion
             return redirect()->back()->withErrors($validador)->withInput();
         }


        // Nota: Obtener los datos del usuario logueado (si es necesario para la vista)
        $usuario_deportista = Auth::user(); // Obtenemos el usuario actual por si lo necesitamos
        $altura = (float) $request->altura_metros; // Convertimos a float
        $peso = (float) $request->peso_kilogramos; // Convertimos a float

        // Aseguramos que altura no sea 0 para evitar division por cero (aunque la validacion ya ayuda)
        if ($altura <= 0) {
             return redirect()->back()->withInput()->with('error', 'La altura debe ser un valor positivo.');
        }
        $resultado_imc = round($peso / ($altura * $altura), 2); // Redondear a 2 decimales

        // --- DETERMINAR CATEGORIA Y BUSCAR DIETA DE LA BD ---
        $categoria_imc_nombre = 'desconocida'; // Nombre de la categoria IMC
        $mensaje_recomendacion_basica = 'No se encontró una recomendación básica para tu IMC.'; // Mensaje por defecto

        // Nota: Determinar la categoria IMC basada en el resultado
        // ¡Asegurate que estos nombres de categoria coincidan EXACTAMENTE con los que usaste en el Seeder y categorias_imc!
        if ($resultado_imc < 18.5) {
            $categoria_imc_nombre = 'Peso Insuficiente';
            $mensaje_recomendacion_basica = 'Tu IMC indica Peso Insuficiente. Se recomienda una dieta para subir de peso.';
        } elseif ($resultado_imc >= 18.5 && $resultado_imc <= 24.9) {
            $categoria_imc_nombre = 'Peso Normal/Ideal';
            $mensaje_recomendacion_basica = 'Tu IMC indica Peso Ideal. Se recomienda mantener hábitos saludables.';
        } elseif ($resultado_imc >= 25.0 && $resultado_imc <= 29.9) {
             $categoria_imc_nombre = 'Sobrepeso';
             $mensaje_recomendacion_basica = 'Tu IMC indica Sobrepeso. Se recomienda una dieta y ejercicio para bajar de peso.';
        } elseif ($resultado_imc >= 30.0) {
             $categoria_imc_nombre = 'Obesidad';
             $mensaje_recomendacion_basica = 'Tu IMC indica Obesidad. Se recomienda una dieta y ejercicio supervisados para bajar de peso.';
        }

        // Nota: Buscar todas las dietas en la base de datos que coincidan con la categoria determinada
        // ¡Usa el nombre de categoria que determinaste arriba!
        $dietas_sugeridas = Dieta::where('categoria', $categoria_imc_nombre)->get();

        $dieta_sugerida_descripcion = 'No se encontró una dieta específica para tu categoría de IMC.'; // Mensaje si no hay dietas

        // Nota: Si se encontraron dietas para esta categoria, selecciona una al azar
        if ($dietas_sugeridas->count() > 0) {
            $dieta_elegida = $dietas_sugeridas->random(); // Selecciona un objeto Dieta al azar de la coleccion
            $dieta_sugerida_descripcion = $dieta_elegida->descripcion_dieta; // Obten la descripcion
        }
        // --- FIN DE LA DETERMINACION DE CATEGORIA Y BUSQUEDA DE DIETA ---


        // Nota: Retornar la vista de la calculadora, pasando los resultados para mostrarlos.
        // Pasamos el nombre de la categoria, el mensaje basico, y la descripcion de la dieta (si se encontro)
        return view('deportista.calculadora', [
             'usuario' => $usuario_deportista,
             'resultado_imc' => $resultado_imc,
             'categoria_imc' => $categoria_imc_nombre, // Pasamos el nombre de la categoria a la vista
             'mensaje_recomendacion' => $mensaje_recomendacion_basica, // Pasamos el mensaje basico
             'descripcion_dieta_sugerida' => $dieta_sugerida_descripcion, // ¡Pasamos la descripcion de la dieta encontrada o el mensaje de no encontrada!
         ])->withInput($request->all()); // Mantener campos del formulario

    }
    // ... resto del controlador ...


    // --- Metodos para la pagina "Actualizar Informacion" ---
    // Nota: Muestra el formulario para actualizar informacion personal del deportista
    public function mostrarActualizarInfo()
    {
        // Nota: Obtenemos el usuario autenticado para mostrar sus datos actuales en el formulario
        $usuario_deportista = Auth::user();
        // Nota: Retornamos la vista de actualizar informacion. Se espera en resources/views/deportista/actualizar_info.blade.php
        // Pasamos el usuario logueado a la vista
        return view('deportista.actualizar_info', ['usuario' => $usuario_deportista]);
    }

    // Nota: Implementa el metodo para guardar los cambios de informacion del deportista
    // Este metodo es llamado por la ruta POST /deportista/actualizar-informacion
    public function guardarActualizarInfo(Request $request) {
         // Nota: Obtener el usuario autenticado (para asegurarse que actualiza solo sus datos)
         $usuario_deportista = Auth::user();

         // Nota: Validar los datos que se pueden actualizar
         // Es crucial validar que el email y documento_identidad sean unicos, PERO ignorando al usuario actual
         $request->validate([
              'nombre' => 'required|string|max:255',
              // El email debe ser unico en la tabla 'users', excepto para el usuario con este $id
              'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($usuario_deportista->id)],
              // El documento de identidad tambien debe ser unico, excepto para el usuario con este $id
              'documento_identidad' => ['required', 'string', Rule::unique('users')->ignore($usuario_deportista->id)],
              'altura_metros' => 'nullable|numeric|gt:0', // Puede ser nulo, pero si no, debe ser num > 0
              'peso_kilogramos' => 'nullable|numeric|gt:0', // Puede ser nulo, pero si no, debe ser num > 0
              'fecha_nacimiento' => 'nullable|date', // Puede ser nulo, pero si no, debe ser fecha valida
          ]);

         // Nota: Actualizar los datos del usuario logueado con los datos validados del request
         $usuario_deportista->nombre = $request->nombre;
         $usuario_deportista->email = $request->email;
         $usuario_deportista->documento_identidad = $request->documento_identidad;
         $usuario_deportista->altura_metros = $request->altura_metros; // Se guarda null si el campo estaba vacio
         $usuario_deportista->peso_kilogramos = $request->peso_kilogramos; // Se guarda null si el campo estaba vacio
         $usuario_deportista->fecha_nacimiento = $request->fecha_nacimiento; // Se guarda null si el campo estaba vacio

         // Nota: Guardar los cambios en la base de datos
         $usuario_deportista->save();

         // Nota: Redirigir de vuelta a la misma pagina de formulario con un mensaje de exito en la sesion flash
         return redirect()->route('deportista.actualizar_info')->with('success', 'Información actualizada correctamente.');
    }


}