<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Para verificar si el usuario esta autenticado
use Symfony\Component\HttpFoundation\Response;

class RevisarRol
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles_permitidos): Response
    {
        // Nota: Primero, verificamos si el usuario esta logueado
        if (!Auth::check()) {
            // Nota: Si no esta logueado, lo enviamos al login
            return redirect()->route('login'); // Asegurarse de que la ruta 'login' exista
        }

        // Nota: Obtenemos el usuario autenticado y su rol
        $usuario_autenticado = Auth::user();
        $rol_usuario = $usuario_autenticado->rol;

        // Nota: Verificamos si el rol del usuario esta en la lista de roles permitidos para esta ruta
        // Los roles permitidos se pasan como argumentos al middleware en las rutas (ej: rol:admin,nutricionista)
        if (!in_array($rol_usuario, $roles_permitidos)) {
            // Nota: Si el rol no esta permitido, redirigimos a algun lugar o mostramos un error
            // Opcion 1: Redirigir a una pagina de "Acceso Denegado" (habria que crearla)
            // return response()->view('errors.403', [], 403); // Ejemplo, requiere vista 403.blade.php

            // Opcion 2: Redirigir de vuelta a la pagina anterior con un mensaje de error
             return redirect()->back()->with('error', 'No tienes permiso para acceder a esta sección.');

            // Opcion 3: Redirigir al menu del usuario si ya esta logueado pero no tiene el rol correcto (mas amigable)
            // Esto es mas complejo, requiere saber a que menu redirigir segun su rol actual
            // return $this->redirigirSegunRol($usuario_autenticado); // Necesitariamos un metodo auxiliar para esto

             // Por ahora, la Opcion 2 es la mas rapida y sencilla
             
        }

        // Nota: Si el usuario esta logueado y tiene un rol permitido, continuamos con la peticion
        return $next($request);
    }

     // Metodo auxiliar (Opcion 3) si quisieramos redirigir al menu correcto si no tiene el rol
     /*
     protected function redirigirSegunRol($usuario)
     {
         switch ($usuario->rol) {
             case 'administrador':
                 return redirect()->route('admin.menu');
             case 'nutricionista':
                 return redirect()->route('nutricionista.menu');
             case 'deportista':
                 return redirect()->route('deportista.menu');
             default:
                 // Si tiene un rol desconocido, lo mandamos al login o a una pagina de error generica
                 return redirect()->route('login')->with('error', 'Rol de usuario desconocido.');
         }
     }
     */
}
