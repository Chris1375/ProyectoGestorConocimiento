<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run for every request to your application.
     *
     * @var array<int, class-string>
     */
    protected $middleware = [
        // Nota: Middleware que se ejecutan en CADA peticion (globales)
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        \App\Http\Middleware\TrustProxies::class, // Si usas un proxy/load balancer
        // \Fruitcake\Cors\HandleCors::class, // Si necesitas soporte CORS (para APIs, por ejemplo)
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array<string, array<int, class-string>>
     */
    protected $middlewareGroups = [
        'web' => [
            // Nota: Middleware para rutas web (manejo de sesion, CSRF, etc.)
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\Session\Middleware\AuthenticateSession::class, // Laravel >= 8.x
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class, // Proteccion contra CSRF
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            // \App\Http\Middleware\SetLocale::class, // Si manejas multiples idiomas
            // \Laravel\Passport\Http\Middleware\CreateFreshApiToken::class, // Si usas Passport
        ],

        'api' => [
            // Nota: Middleware para rutas API (normalmente sin sesion/cookies)
            \Illuminate\Routing\Middleware\ThrottleRequests::class.':api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            // \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class, // Si usas Sanctum para SPA
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array<string, class-string|\Illuminate\Routing\Middleware\SubstituteBindings>
     */
    protected $routeMiddleware = [
        // Nota: Middlewares que se asignan individualmente a rutas o grupos de rutas

        // Middlewares de autenticacion y autorizacion por defecto de Laravel
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class, // Para Gates y Policies
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class, // Redirige si YA esta autenticado
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

        // ---- ¡Aquí es donde registras tu middleware de rol! ----
        'rol' => \App\Http\Middleware\RevisarRol::class, // Nota: Registramos nuestro middleware con el alias 'rol'
        // ----------------------------------------------------
    ];

    /**
     * The priority-assigned route middleware.
     *
     * This gives non-committed middleware a back row when
     * runs behind the committed middleware.
     *
     * @var array<class-string>
     */
    protected $middlewarePriority = [
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\Authenticate::class,
        \Illuminate\Session\Middleware\AuthenticateSession::class, // Laravel >= 8.x
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
        \Illuminate\Auth\Middleware\Authorize::class, // 'can' middleware
        // \Fruitcake\Cors\HandleCors::class, // Si usas CORS
    ];
}