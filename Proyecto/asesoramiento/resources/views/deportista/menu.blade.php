<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Deportista</title>
     {{-- Link al archivo CSS basico --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <h1>Bienvenido, {{ $usuario->nombre }} (Deportista)</h1>
    <p>Este es el menú del deportista.</p>

     {{-- Nota: Enlaces a las secciones del deportista --}}
    <ul>
        {{-- Nota: El enlace ahora apunta a la ruta nombrada 'deportista.calculadora' --}}
        <li><a href="{{ route('deportista.calculadora') }}">Calculadora IMC y Plan</a></li> {{-- Eliminamos (Pendiente) --}}
         {{-- Nota: El enlace ahora apunta a la ruta nombrada 'deportista.actualizar_info' --}}
        <li><a href="{{ route('deportista.actualizar_info') }}">Actualizar Información</a></li> {{-- Eliminamos (Pendiente) --}}
        {{-- TODO: Añadir mas enlaces si se crean mas funcionalidades --}}
    </ul>

    {{-- Nota: Formulario para cerrar sesion --}}
     <form action="{{ route('logout') }}" method="POST" style="margin-top: 20px;">
        @csrf {{-- Esencial para proteccion CSRF en metodos POST --}}
        <button type="submit">Cerrar Sesión</button>
    </form>

    {{-- Nota: Pie de pagina --}}
    <footer style="text-align: center; margin-top: 40px;">
        <p>&copy; {{ date('Y') }} Asesoramiento Nutricional Deportivo</p>
    </footer>

</body>
</html>