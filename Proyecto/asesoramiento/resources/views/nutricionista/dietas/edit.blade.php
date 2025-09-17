{{-- Extiende de tu layout principal si tienes uno --}}
{{-- @extends('layouts.app') --}}

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Dieta - Nutricionista</title>
    {{-- Link al archivo CSS basico --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <h1>Editar Dieta</h1>

    {{-- Mostrar errores de validacion si los hay --}}
    @if ($errors->any())
        <div class="alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulario para actualizar la dieta --}}
    {{-- Usamos el metodo PUT/PATCH para la actualizacion, segun las rutas resource --}}
    <form action="{{ route('nutricionista.dietas.update', $dieta->id) }}" method="POST">
        @csrf {{-- Proteccion CSRF --}}
        @method('PUT') {{-- Especificamos el metodo PUT para la actualizacion --}}

        <div class="campo">
            <label for="categoria">Categoría IMC:</label>
            <select id="categoria" name="categoria" required>
                <option value="">-- Selecciona una Categoría --</option>
                {{-- Iteramos sobre las categorias para el dropdown --}}
                {{-- Las categorias vienen del controlador via $categorias = CategoriaImc::orderBy(...)->get(); --}}
                @foreach ($categorias as $categoria)
                    {{-- Seleccionamos la categoria actual de la dieta --}}
                    <option value="{{ $categoria->nombre_categoria }}" {{ old('categoria', $dieta->categoria) == $categoria->nombre_categoria ? 'selected' : '' }}>
                        {{ $categoria->nombre_categoria }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <label for="descripcion_dieta">Descripción de la Dieta:</label>
            {{-- old() para mantener el valor en caso de error, si no hay error, muestra el valor de la dieta --}}
            <textarea id="descripcion_dieta" name="descripcion_dieta" rows="10" required>{{ old('descripcion_dieta', $dieta->descripcion_dieta) }}</textarea>
        </div>

        {{-- Puedes añadir mas campos del formulario aqui --}}

        <button type="submit">Actualizar Dieta</button>
    </form>

    <hr>
    {{-- Enlace para regresar a la lista de dietas --}}
    <p><a href="{{ route('nutricionista.dietas.index') }}">Regresar a la Lista de Dietas</a></p>

    {{-- Nota: Pie de pagina --}}
    <footer style="text-align: center; margin-top: 40px;">
        <p>&copy; {{ date('Y') }} Asesoramiento Nutricional Deportivo</p>
    </footer>

</body>
</html>