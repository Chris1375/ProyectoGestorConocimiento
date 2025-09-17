<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Nutricionistas - Administrador</title>
    {{-- Link al archivo CSS basico --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <h1>Gestionar Nutricionistas (Administrador)</h1>

    {{-- Sección del formulario de búsqueda --}}
    <form action="{{ route('admin.nutricionistas.buscar') }}" method="POST">
        @csrf {{-- Proteccion CSRF para formulario POST --}}
        <h2>Buscar Nutricionista por Documento</h2>

        {{-- Nota: Mostrar errores de validacion si los hay (usualmente del formulario actual) --}}
        @if ($errors->any())
            <div class="alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="campo">
            <label for="documento_buscar">Documento de Identidad:</label>
            {{-- old('documento_buscar') para mantener el valor si falla la validacion --}}
            <input type="text" id="documento_buscar" name="documento_buscar" value="{{ old('documento_buscar') }}" required>
        </div>

        <button type="submit">Buscar Nutricionista</button>
    </form>

    {{-- Sección para mostrar el resultado de la búsqueda --}}
    {{-- @isset($nutricionista) es una directiva de Blade para verificar si la variable $nutricionista existe y no es null --}}
    {{-- La variable $nutricionista se pasa a la vista desde el controlador si se encontro uno usando ->with('nutricionista', ...) --}}
    @isset($nutricionista)
        <hr>
        <h2>Información del Nutricionista Encontrado</h2>
        {{-- Puedes añadir mas estilos a esta clase en style.css --}}
        <div class="nutricionista-info">
            <p><strong>Nombre:</strong> {{ $nutricionista->nombre }}</p>
            <p><strong>Documento:</strong> {{ $nutricionista->documento_identidad }}</p>
            <p><strong>Email:</strong> {{ $nutricionista->email }}</p>
            <p><strong>Rol:</strong> {{ $nutricionista->rol }}</p>
            {{-- TODO: Aquí podrian ir los campos editables y el boton de guardar si implementamos esas funcionalidades --}}
            {{-- <form action="{{ route('admin.nutricionistas.guardar', $nutricionista->id) }}" method="POST"> --}}
            {{-- @csrf --}}
            {{-- <input type="hidden" name="_method" value="POST">  Usar POST, no PUT/PATCH para simplificar por ahora --}}
            {{-- <div class="campo"> <label for="nombre_edit">Nombre:</label> <input type="text" id="nombre_edit" name="nombre" value="{{ $nutricionista->nombre }}"> </div> --}}
            {{-- ... otros campos ... --}}
            {{-- <button type="submit">Guardar Cambios</button> --}}
            {{-- </form> --}}
        </div>
    @endisset

    {{-- Sección para mostrar mensaje de error si no se encontro --}}
    {{-- session('error') verifica si hay un mensaje de error en la sesion flash (pasado desde el controlador si no se encontro) --}}
    @if (session('error'))
        <hr>
        <div class="alert-danger">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    {{-- Sección para mostrar mensaje de exito (ej: después de guardar cambios si se implementa) --}}
    {{-- session('success') verifica si hay un mensaje de exito en la sesion flash --}}
    @if (session('success'))
         <hr>
         <div class="alert-success">
             <p>{{ session('success') }}</p>
         </div>
     @endif


    <hr>

    {{-- Enlace para regresar al menu principal del administrador --}}
    <p><a href="{{ route('admin.menu') }}">Regresar al Menú del Administrador</a></p>

    {{-- Nota: Pie de pagina --}}
    <footer style="text-align: center; margin-top: 40px;">
        <p>&copy; {{ date('Y') }} Asesoramiento Nutricional Deportivo</p>
    </footer>

</body>
</html>