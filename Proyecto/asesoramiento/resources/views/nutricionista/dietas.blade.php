<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Dietas - Nutricionista</title>
    {{-- Link al archivo CSS basico --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <h1>Gestionar Dietas (Nutricionista)</h1>

    {{-- Nota: Mostrar mensajes de sesion flash (ej: Dieta agregada/actualizada/eliminada!) --}}
    @if (session('success'))
        <div class="alert-success">
            <p>{{ session('success') }}</p>
        </div>
    @endif
    @if (session('error'))
        <div class="alert-danger">
            <p>{{ session('error') }}</p>
        </div>
    @endif


    {{-- Sección para mostrar la lista de dietas, agrupadas por categoria --}}
    {{-- Iteramos sobre las categorias pasadas desde el controlador --}}
    @if ($categorias->count() > 0)
        @foreach ($categorias as $categoria)
            {{-- Mostramos un subtitulo para cada categoria --}}
            <h2>Dietas para: {{ $categoria->nombre_categoria }}</h2>

            {{-- Iteramos sobre las dietas que pertenecen a esta categoria --}}
            {{-- $dietas_por_categoria[$categoria->nombre_categoria] obtiene la lista de dietas para la categoria actual --}}
            @if (isset($dietas_por_categoria[$categoria->nombre_categoria]) && $dietas_por_categoria[$categoria->nombre_categoria]->count() > 0)
                <ul>
                    @foreach ($dietas_por_categoria[$categoria->nombre_categoria] as $dieta)
                        <li>
                            {{-- Mostramos la descripcion de la dieta --}}
                            {{ $dieta->descripcion_dieta }}
                            {{-- TODO: Añadir botones para Editar y Eliminar si implementamos esas funcionalidades --}}
                             {{-- <a href="#">Editar</a> | <a href="#">Eliminar</a> --}}
                        </li>
                    @endforeach
                </ul>
            @else
                <p>No hay dietas definidas para esta categoría aún.</p>
            @endif
            <hr> {{-- Separador entre categorias --}}
        @endforeach
    @else
        <p>No hay categorías de IMC definidas o dietas disponibles.</p>
    @endif


    {{-- TODO: Añadir formulario o boton para Agregar Nueva Dieta si implementamos esa funcionalidad --}}
    {{-- <p><button>Agregar Nueva Dieta</button></p> --}}


    {{-- Enlace para regresar al menu principal del nutricionista --}}
    <p><a href="{{ route('nutricionista.menu') }}">Regresar al Menú del Nutricionista</a></p>

    {{-- Nota: Pie de pagina --}}
    <footer style="text-align: center; margin-top: 40px;">
        <p>&copy; {{ date('Y') }} Asesoramiento Nutricional Deportivo</p>
    </footer>

</body>
</html>