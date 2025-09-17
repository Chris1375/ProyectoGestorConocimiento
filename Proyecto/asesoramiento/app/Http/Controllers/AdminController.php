<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // Nota: Importamos el modelo User
use Illuminate\Support\Facades\Validator; // Nota: Para la validacion en buscarNutricionista
use Illuminate\Validation\Rule; // Nota: Podria ser necesario para Rule::unique si implementas editar


// Nota: Controlador para manejar las funcionalidades del rol Administrador
class AdminController extends Controller
{
    // Nota: Muestra la pagina del menu del administrador
    public function mostrarMenuAdmin()
    {
        // Nota: Obtenemos el usuario autenticado para mostrar su informacion en la vista
        $usuario_admin = Auth::user();
        // Nota: Retornar la vista admin/menu.blade.php y pasarle los datos del usuario
        return view('admin.menu', ['usuario' => $usuario_admin]);
    }

    // Nota: Muestra la pagina de Generar Reportes con listas de usuarios por rol
    // Obtiene los usuarios deportistas y nutricionistas de la BD
    public function mostrarReportes()
    {
        // Nota: Obtenemos todos los usuarios que tienen el rol 'deportista'
        $deportistas = User::where('rol', 'deportista')->get(); // get() trae todos los resultados que coincidan

        // Nota: Obtenemos todos los usuarios que tienen el rol 'nutricionista'
        $nutricionistas = User::where('rol', 'nutricionista')->get();

        // Nota: Retornamos la vista para los reportes y le pasamos las listas de deportistas y nutricionistas
        // La vista se espera en resources/views/admin/reportes.blade.php
        return view('admin.reportes', [
            'deportistas' => $deportistas,
            'nutricionistas' => $nutricionistas,
        ]);
    }


    // Nota: Muestra la pagina para gestionar nutricionistas (con formulario de busqueda)
    // Tambien recibe datos si se redirige desde la busqueda
    public function mostrarGestionNutricionistas(Request $request)
    {
        // Nota: Obtenemos el usuario autenticado (por si lo necesitamos en la vista)
        $usuario_admin = Auth::user();

        // Nota: Comprobamos si hay un nutricionista pasado a la vista desde la sesion flash (despues de una busqueda)
        // session('nutricionista') recupera un dato flash de la sesion si existe (disponible solo por 1 peticion)
        $nutricionista_encontrado = session('nutricionista');

        // Nota: Comprobamos si hay un mensaje de error pasado a la vista (ej: si no se encontro nutricionista)
        $mensaje_error = session('error');

         // Nota: Comprobamos si hay un mensaje de exito pasado a la vista (ej: despues de guardar cambios si se implementa)
        $mensaje_exito = session('success');


        // Nota: Retornamos la vista de gestion de nutricionistas
        // Le pasamos los datos necesarios
        // La vista se espera en resources/views/admin/gestionar_nutricionistas.blade.php
        return view('admin.gestionar_nutricionistas', [
            'usuario' => $usuario_admin, // Pasamos el usuario logueado
            'nutricionista' => $nutricionista_encontrado, // Pasamos el nutricionista encontrado (sera null si no hay)
            'mensaje_error' => $mensaje_error, // Pasamos el mensaje de error (sera null si no hay)
            'mensaje_exito' => $mensaje_exito, // Pasamos el mensaje de exito (sera null si no hay)
        ]);
    }

    // Nota: Procesa el formulario de busqueda de nutricionistas por documento
    // Este metodo es llamado por la ruta POST /administrador/nutricionistas/buscar
    public function buscarNutricionista(Request $request)
    {
        // Nota: Validamos que el campo 'documento_buscar' sea requerido
        $request->validate([
            'documento_buscar' => 'required|string',
        ]);

        $documento = $request->documento_buscar;

        // Nota: Buscamos en la base de datos un usuario con el rol 'nutricionista'
        // Y cuyo documento_identidad coincida con el buscado
        // first() trae el primer resultado que coincida, o null si no encuentra ninguno
        $nutricionista_encontrado = User::where('rol', 'nutricionista')
                                       ->where('documento_identidad', $documento)
                                       ->first();

        // Nota: Si se encontro un nutricionista:
        if ($nutricionista_encontrado) {
            // Nota: Redirigimos de vuelta a la pagina de gestion,
            // Y pasamos el objeto nutricionista encontrado a la sesion flash usando with().
             return redirect()->route('admin.gestionar_nutricionistas')->with('nutricionista', $nutricionista_encontrado);
        } else {
            // Nota: Si no se encontro:
            // Redirigimos de vuelta a la pagina de gestion con un mensaje de error en la sesion flash.
             return redirect()->route('admin.gestionar_nutricionistas')->with('error', 'Nutricionista no encontrado con ese documento o no tiene el rol de nutricionista.');
        }
    }


    // TODO: Implementar metodo para guardar cambios del nutricionista (si hacemos la edicion)
    /*
    public function guardarNutricionista(Request $request, $id_nutricionista) {
         // Nota: Validar los datos que se pueden editar (nombre, email, etc.)
         $request->validate([
              'nombre' => 'required|string|max:255',
              // Validacion para email unico, ignorando al usuario actual
              'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($id_nutricionista)],
              // Validacion para documento unico, ignorando al usuario actual
              'documento_identidad' => ['required', 'string', Rule::unique('users')->ignore($id_nutricionista)],
              // Puedes añadir validacion para otros campos si los permites editar
         ]);

         // Nota: Buscar el nutricionista por ID y asegurarse de que tenga el rol correcto
         $nutricionista = User::where('rol', 'nutricionista')->find($id_nutricionista);

         // Nota: Si no se encuentra o no es nutricionista, redirigir con error
         if (!$nutricionista) {
             return redirect()->route('admin.gestionar_nutricionistas')->with('error', 'Error: Nutricionista no encontrado o rol incorrecto.');
         }

         // Nota: Actualizar los datos del nutricionista
         $nutricionista->nombre = $request->nombre;
         $nutricionista->email = $request->email;
         $nutricionista->documento_identidad = $request->documento_identidad;
         // Actualizar otros campos si aplica

         // Nota: Guardar los cambios en la base de datos
         $nutricionista->save();

         // Nota: Redirigir de vuelta a la pagina de gestion con un mensaje de exito
         // Opcional: Podrias pasar el nutricionista actualizado de nuevo a la vista si quieres mostrarlo al regresar
         return redirect()->route('admin.gestionar_nutricionistas')->with('success', 'Nutricionista actualizado correctamente.');
    }
    */

}