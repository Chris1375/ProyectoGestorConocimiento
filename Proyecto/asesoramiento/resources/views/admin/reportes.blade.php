<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Título de la Página</title>
        {{-- Nota: Link al archivo CSS que creamos --}}
        <link rel="stylesheet" href="{{ asset('css/style.css') }}"> {{-- ¡Añade esta linea! --}}
        {{-- ... otros elementos en el head ... --}}
    </head>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - Administrador</title>
    {{-- Nota: Aquí linkearemos el archivo CSS basico mas adelante para que se vea mejor --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}"> {{-- Añadiremos este archivo en el paso de UI --}}

</head>
<body>

    <h1>Reportes del Sistema (Administrador)</h1>

    {{-- Sección para Deportistas --}}
    <h2>Lista de Deportistas</h2>
    {{-- Nota: Mostramos una tabla solo si hay deportistas --}}
    @if ($deportistas->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Documento</th>
                    <th>Email</th>
                    <th>Rol</th>
                </tr>
            </thead>
            <tbody>
                {{-- Nota: Iteramos sobre la coleccion de deportistas que nos llego del controlador --}}
                @foreach ($deportistas as $deportista)
                    <tr>
                        <td>{{ $deportista->nombre }}</td>
                        <td>{{ $deportista->documento_identidad }}</td>
                        <td>{{ $deportista->email }}</td>
                        <td>{{ $deportista->rol }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No hay deportistas registrados en el sistema.</p>
    @endif

    <hr> {{-- Linea separadora --}}

    {{-- Sección para Nutricionistas --}}
    <h2>Lista de Nutricionistas</h2>
    {{-- Nota: Mostramos una tabla solo si hay nutricionistas --}}
    @if ($nutricionistas->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Documento</th>
                    <th>Email</th>
                    <th>Rol</th>
                </tr>
            </thead>
            <tbody>
                 {{-- Nota: Iteramos sobre la coleccion de nutricionistas que nos llego del controlador --}}
                @foreach ($nutricionistas as $nutricionista)
                    <tr>
                        <td>{{ $nutricionista->nombre }}</td>
                        <td>{{ $nutricionista->documento_identidad }}</td>
                        <td>{{ $nutricionista->email }}</td>
                        <td>{{ $nutricionista->rol }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No hay nutricionistas registrados en el sistema.</p>
    @endif

    <hr>

    {{-- Nota: Enlace para regresar al menu principal del administrador --}}
    {{-- Usamos la funcion route() con el nombre que le dimos a la ruta del menu --}}
    <p><a href="{{ route('admin.menu') }}">Regresar al Menú del Administrador</a></p>


</body>
</html>