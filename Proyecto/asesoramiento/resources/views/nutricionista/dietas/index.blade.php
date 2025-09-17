{{-- Extiende de tu layout principal si tienes uno --}}
{{-- @extends('layouts.app') --}}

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

    <h1>Gestionar Dietas</h1>

    {{-- Mostrar mensajes de exito o error si los hay --}}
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

    {{-- Enlace para crear una nueva dieta --}}
    <p><a href="{{ route('nutricionista.dietas.create') }}">Crear Nueva Dieta</a></p>

    {{-- Tabla para mostrar las dietas existentes --}}
    @if ($dietas->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Categoría</th>
                    <th>Descripción</th>
                    {{-- <th>Creado por</th> --}} {{-- Si quieres mostrar quien la creo --}}
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                {{-- Iteramos sobre la coleccion de dietas que nos llego del controlador --}}
                @foreach ($dietas as $dieta)
                    <tr>
                        <td>{{ $dieta->id }}</td>
                        {{-- Esta linea accede a $dieta->categoria, que es una columna en la tabla 'dietas'. --}}
                        {{-- NO esta buscando la tabla 'categoria_imcs' aqui. --}}
                        <td>{{ $dieta->categoria }}</td>
                        {{-- Usamos nl2br para mostrar los saltos de linea de la descripcion --}}
                        <td>{!! nl2br(e(Str::limit($dieta->descripcion_dieta, 150))) !!}</td> {{-- Mostramos una parte limitada de la descripcion --}}
                        {{-- <td>{{ $dieta->creadoPor->nombre ?? 'N/A' }}</td> --}} {{-- Si tienes relacion con User model --}}
                        <td>
                            {{-- Enlace para editar la dieta --}}
                            <a href="{{ route('nutricionista.dietas.edit', $dieta->id) }}">Editar</a>

                            {{-- Formulario para eliminar la dieta --}}
                            <form action="{{ route('nutricionista.dietas.destroy', $dieta->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta dieta?');" style="display:inline;">
                                @csrf {{-- Proteccion CSRF --}}
                                @method('DELETE') {{-- Metodo DELETE para la ruta resource --}}
                                <button type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No hay dietas registradas.</p>
    @endif

    <hr>
    {{-- Enlace para regresar al menu principal del nutricionista --}}
    <p><a href="{{ route('nutricionista.menu') }}">Regresar al Menú del Nutricionista</a></p>

    {{-- Nota: Pie de pagina --}}
    <footer style="text-align: center; margin-top: 40px;">
        <p>&copy; {{ date('Y') }} Asesoramiento Nutricional Deportivo</p>
    </footer>

</body>
</html>