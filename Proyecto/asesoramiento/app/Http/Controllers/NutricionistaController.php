<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Para acceder al usuario autenticado
use App\Models\Dieta; // Importar el modelo Dieta, lo necesitaremos aqui
use App\Models\CategoriaImc; // Si es necesario importar CategoriaImc (para obtener categorias)
use Illuminate\Validation\Rule; // Para validacion Rule::in


// Nota: Controlador para manejar las funcionalidades del rol Nutricionista
class NutricionistaController extends Controller
{
    // Nota: Muestra la pagina del menu del nutricionista
    public function mostrarMenuNutricionista()
    {
        // Nota: Obtenemos el usuario autenticado
        $usuario_nutricionista = Auth::user();
        // Nota: Retornar la vista nutricionista/menu.blade.php
        return view('nutricionista.menu', ['usuario' => $usuario_nutricionista]);
    }

    // --- Metodos para la pagina "Gestionar Dietas" ---
    // Nota: Implementa el metodo para mostrar la lista de dietas existentes
    public function mostrarGestionDietas()
    {
         // Nota: Podemos obtener todas las dietas existentes para mostrarlas
         // Dieta::all() trae todos los registros de la tabla 'dietas'
         $dietas = Dieta::all();

         // Nota: Opcional: Si quieres agruparlas por categoria para mostrarlas mejor
         // Podemos obtener las categorias existentes (si tienes la tabla categorias_imc con datos)
         $categorias = CategoriaImc::all(); // Obtener todas las categorias IMC
         $dietas_por_categoria = [];

         foreach ($categorias as $categoria) {
             // Para cada categoria, obtener las dietas que coinciden con su nombre
             $dietas_por_categoria[$categoria->nombre_categoria] = Dieta::where('categoria', $categoria->nombre_categoria)->get();
         }

         // Nota: Retornar la vista de gestion de dietas. Se espera en resources/views/nutricionista/dietas.blade.php
         // Pasamos la lista de dietas y/o las dietas agrupadas por categoria a la vista
         return view('nutricionista.dietas', [
              'dietas' => $dietas, // Pasar todas las dietas (opcional si usas dietas_por_categoria)
              'dietas_por_categoria' => $dietas_por_categoria, // Pasar dietas agrupadas
              'categorias' => $categorias, // Pasar las categorias (util para mostrar los grupos)
          ]);
    }


    // TODO: Implementar metodos para Agregar, Editar, Eliminar dietas
    /*
    public function agregarDieta(Request $request) {
         // Nota: Validar los datos de la nueva dieta
         $request->validate([
              'categoria' => ['required', 'string', Rule::in(['Peso Insuficiente', 'Peso Ideal', 'Sobrepeso', 'Sobrepeso', 'Obesidad'])], // Validar que la categoria sea una de las esperadas (ajusta si tus nombres de categoria son diferentes)
              'descripcion_dieta' => 'required|string',
          ]);

         // Nota: Crear la nueva dieta en la base de datos
         $nueva_dieta = Dieta::create([
              'categoria' => $request->categoria,
              'descripcion_dieta' => $request->descripcion_dieta,
              'creado_por_id' => Auth::id(), // Asignar el ID del nutricionista logueado como creador
          ]);

         // Nota: Redirigir de vuelta a la pagina de gestion con un mensaje de exito
         return redirect()->route('nutricionista.dietas')->with('success', 'Dieta agregada correctamente.'); // Redirigir a la ruta nombrada de gestion de dietas
    }

    // Necesitarias una vista para mostrar el formulario de edicion, o usar modals/JS en la vista de lista
    public function editarDieta(Request $request, $id_dieta) {
         // Nota: Validar los datos actualizados de la dieta
         $request->validate([
              'categoria' => ['required', 'string', Rule::in(['Peso Insuficiente', 'Peso Ideal', 'Sobrepeso', 'Obesidad'])], // Ajusta las categorias
              'descripcion_dieta' => 'required|string',
          ]);

         // Nota: Buscar la dieta por su ID y asegurarse de que exista
         $dieta = Dieta::find($id_dieta);

         // Nota: Si no se encuentra la dieta, redirigir con error
         if (!$dieta) {
             return redirect()->route('nutricionista.dietas')->with('error', 'Dieta no encontrada.'); // Redirigir a la ruta de gestion
         }

         // Nota: Actualizar los datos de la dieta
         $dieta->categoria = $request->categoria;
         $dieta->descripcion_dieta = $request->descripcion_dieta;
         // Opcional: Actualizar el campo creado_por_id si quieres reflejar el ultimo editor
         // $dieta->creado_por_id = Auth::id();

         // Nota: Guardar los cambios en la base de datos
         $dieta->save();

         // Nota: Redirigir de vuelta con un mensaje de exito
         return redirect()->route('nutricionista.dietas')->with('success', 'Dieta actualizada correctamente.'); // Redirigir a la ruta de gestion
    }

    // Necesitarias un formulario (usando metodo POST y un campo hidden _method = DELETE) o un enlace con JS para enviar la peticion DELETE
    public function eliminarDieta($id_dieta) {
         // Nota: Buscar la dieta por su ID
         $dieta = Dieta::find($id_dieta);

         // Nota: Si no se encuentra, redirigir con error
         if (!$dieta) {
             return redirect()->route('nutricionista.dietas')->with('error', 'Dieta no encontrada.'); // Redirigir a la ruta de gestion
         }

         // Nota: Eliminar la dieta
         $dieta->delete();

         // Nota: Redirigir de vuelta con un mensaje de exito
         return redirect()->route('nutricionista.dietas')->with('success', 'Dieta eliminada correctamente.'); // Redirigir a la ruta de gestion
    }
    */
}