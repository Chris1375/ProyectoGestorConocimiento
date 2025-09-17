<?php

namespace App\Http\Controllers; // Nota: Asegurarse que el namespace sea correcto

use Illuminate\Http\Request;
use App\Models\User; // Importar el modelo User
use Illuminate\Support\Facades\Hash; // Para hashear la contraseña
use Illuminate\Support\Facades\Auth; // Para la autenticacion
use Illuminate\Support\Facades\Validator; // Para validar datos de entrada
use Illuminate\Validation\Rule; // Para reglas de validacion mas avanzadas (como Rule::in)


// Nota: Controlador para manejar todo el flujo de autenticacion (registro, login, logout)
class AuthController extends Controller
{
    // Nota: Muestra el formulario de registro
    public function mostrarFormularioRegistro()
    {
        // Nota: Simplemente retornamos la vista del formulario de registro
        // Se asume que la vista esta en resources/views/auth/registro.blade.php
        return view('auth.registro');
    }


    public function procesarRegistro(Request $request)
    {
        // Nota: Validamos los campos que llegan del formulario, incluyendo el rol seleccionado
        $validador = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'documento_identidad' => 'required|string|unique:users', // Documento es requerido, string, debe ser unico en la tabla users
            'email' => 'required|string|email|unique:users|max:255', // Email es requerido, string, formato email, debe ser unico en users, max 255
            'password' => 'required|string|min:8|confirmed', // Contraseña es requerida, string, minimo 8 caracteres, debe coincidir con password_confirmation
            // Nota: Validacion del campo rol - debe ser requerido y uno de los valores permitidos
            'rol' => ['required', 'string', Rule::in(['deportista', 'nutricionista', 'administrador'])], // Solo permitir estos 3 valores
        ], [
            // --- Mensajes personalizados (tercer argumento de Validator::make) ---
            // Formato: 'nombre_del_campo.nombre_de_la_regla' => 'Tu mensaje personalizado',

            'nombre.required' => 'El campo nombre es obligatorio.',
            'documento_identidad.required' => 'El campo documento de identidad es obligatorio.',
            'documento_identidad.unique' => 'Este documento de identidad ya está registrado.',
            'email.required' => 'El campo correo electrónico es obligatorio.',
            'email.email' => 'Por favor, introduce una dirección de correo electrónico válida.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'password.required' => 'El campo contraseña es obligatorio.',
            'password.min' => 'La contraseña debe tener al menos :min caracteres.', // Laravel reemplazara :min con el valor (8)
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'rol.required' => 'Debes seleccionar un rol.',
            'rol.in' => 'El rol seleccionado no es válido.', // Mensaje para la regla Rule::in
            // Añade aqui otros mensajes personalizados si usas mas reglas y quieres traducirlas
        ]);

        // Nota: Si la validacion falla (ej: campos vacios, email ya existe, rol invalido), redirigimos de vuelta con los errores y los datos antiguos
        if ($validador->fails()) {
            return redirect()->back()->withErrors($validador)->withInput();
        }


        $nuevo_usuario = User::create([
            'nombre' => $request->nombre,
            'documento_identidad' => $request->documento_identidad,
            'email' => $request->email,
            'password' => Hash::make($request->password), // hashear la contraseña por seguridad antes de guardarla
            'rol' => $request->rol, // Nota: Usamos el rol seleccionado por el usuario (ya validado)

        ]);

        // Redirigir al usuario despues del registro exitoso
        return redirect()->route('login')->with('success', '¡Registro exitoso! Ahora puedes iniciar sesión con tu email y contraseña.');
    }

    public function mostrarFormularioLogin()
    {
        // Nota: Verificamos si hay un usuario autenticado actualmente
        if (Auth::check()) {
             // Nota: Si ya esta logueado, obtenemos el usuario y redirigimos segun su rol
             $usuario_logueado = Auth::user();
             switch ($usuario_logueado->rol) {
                 case 'administrador':
                     return redirect()->route('admin.menu');
                 case 'nutricionista':
                     return redirect()->route('nutricionista.menu');
                 case 'deportista':
                     return redirect()->route('deportista.menu');
                 default:
                      // Nota: Si tiene un rol desconocido al intentar acceder al login estando logueado,
                      // cerramos sesion y lo mandamos al login "limpio".
                      Auth::logout();
                      return redirect()->route('login')->with('error', 'Tu rol de usuario es invalido. Sesion cerrada.');
             }
        }

        // Nota: Si no hay un usuario logueado, simplemente retornamos la vista del formulario de login
        // Se asume que la vista esta en resources/views/auth/login.blade.php
        return view('auth.login');
    }

    // Nota: Procesa los datos enviados desde el formulario de login
    public function procesarLogin(Request $request)
    {
         // Nota: Validamos solo email y password para el intento de login
         $credenciales = $request->validate([
             'email' => 'required|email',
             'password' => 'required',
         ]);

        // Nota: Intentamos autenticar al usuario usando las credenciales proporcionadas
         // Auth::attempt() busca un usuario por el email y verifica si la contraseña (hasheada) coincide.
         if (Auth::attempt($credenciales)) {
             // Nota: Si la autenticacion es exitosa, regeneramos la ID de la sesion para seguridad (prevencion de fijacion de sesion)
             $request->session()->regenerate();

             // Nota: Obtenemos el usuario autenticado (el objeto User)
             $usuario_autenticado = Auth::user();

             // Nota: Redirigimos al usuario a la pagina correspondiente a su rol despues de loguearse
             // redirect()->intended() intenta redirigir a la URL que el usuario intentaba acceder ANTES de ser interceptado por el middleware 'auth'.
             // Si no hay una URL intended (ej: accedio directo al login), redirige a la ruta que le damos como argumento (route('admin.menu'), etc.)
             switch ($usuario_autenticado->rol) {
                 case 'administrador':
                     return redirect()->intended(route('admin.menu'));
                 case 'nutricionista':
                     return redirect()->intended(route('nutricionista.menu'));
                 case 'deportista':
                     return redirect()->intended(route('deportista.menu'));
                 default:
                      // Nota: Si el usuario se loguea pero tiene un rol inesperado, cerramos sesion y lo mandamos al login.
                      Auth::logout();
                      return redirect()->route('login')->with('error', 'Error al iniciar sesion con tu rol. Sesion cerrada.');
             }

         }

        // Nota: Si el intento de autenticacion falla (credenciales incorrectas), redirigimos de vuelta al formulario de login
         // back()->withErrors() envia un array de errores a la sesion flash, que luego se puede mostrar en la vista.
         // ->onlyInput('email') mantiene el valor del campo email en el formulario.
         return back()->withErrors([
             'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
         ])->onlyInput('email');

    }

    // Nota: Cierra la sesion del usuario autenticado
    public function cerrarSesion(Request $request)
    {
        // Nota: Cerramos la sesion del usuario actual
        Auth::logout();

        // Nota: Invalidamos completamente la sesion actual (borra todos los datos de sesion)
        $request->session()->invalidate();

        // Nota: Regeneramos el token CSRF de la sesion para evitar ataques
        $request->session()->regenerateToken();

        // Nota: Redirigimos al usuario a la pagina de login despues de cerrar sesion
        return redirect()->route('login');
    }
}