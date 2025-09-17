<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

// Nota: Middleware para configurar proxies, necesario si la app esta detras de un proxy/load balancer
class TrustProxies extends Middleware
{
    /**
     * The trusted proxies for this application.
     *
     * @var array<int, string>|string|null
     */
    protected $proxies; // Nota: Lista de IPs de proxies confiables

    /**
     * The headers that should be used to detect proxies.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR | // Nota: Usar el encabezado X-Forwarded-For (IP del cliente)
        Request::HEADER_X_FORWARDED_HOST | // Nota: Usar el encabezado X-Forwarded-Host (Host original)
        Request::HEADER_X_FORWARDED_PORT | // Nota: Usar el encabezado X-Forwarded-Port (Puerto original)
        Request::HEADER_X_FORWARDED_PROTO; // Nota: Usar el encabezado X-Forwarded-Proto (http o https original)
        // Nota: Eliminamos Request::HEADER_X_FORWARDED_AWS porque causaba error en tu entorno

    // Nota: Puedes configurar $proxies con las IPs de tus proxies si tienes
    // Ejemplo: protected $proxies = ['192.168.1.1', '192.168.1.2'];
    // O usar '*' si confias en cualquier proxy (menos seguro, no recomendado en produccion)
    // protected $proxies = '*';
}