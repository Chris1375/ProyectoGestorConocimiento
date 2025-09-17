<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Nota: Lo agregamos por si acaso, aunque la clase base ya lo usa

// Nota: Este middleware verifica si el usuario esta autenticado. Si no, lo redirige al login.
class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Nota: Si la peticion NO espera una respuesta JSON (es decir, es una peticion web normal)
        // y el usuario no esta logueado, lo redirigimos a la ruta nombrada 'login'.
        // Asegurarse de que tienes una ruta con name('login') en web.php
        return $request->expectsJson() ? null : route('login');
    }
}