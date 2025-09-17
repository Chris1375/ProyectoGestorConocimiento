<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Nutricionista</title>
    {{-- Link al archivo CSS basico --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <h1>Bienvenido, {{ $usuario->nombre }} (Nutricionista)</h1>
    <p>Este es el menú del nutricionista.</p>

    {{-- Nota: Enlaces a las secciones del nutricionista --}}
    <ul>
        {{-- Nota: Corregimos el nombre de la ruta al índice de la gestion de dietas --}}
        <li><a href="{{ route('nutricionista.dietas.index') }}">Gestionar Dietas</a></li> {{-- ¡Corregido! --}}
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