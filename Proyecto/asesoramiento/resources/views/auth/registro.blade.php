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
    <title>Registro</title>
    {{-- Nota: Aquí podriamos linkear un archivo CSS basico --}}
    <style>
        body { font-family: sans-serif; }
        .contenedor-formulario { width: 300px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; }
        .campo { margin-bottom: 15px; }
        .campo label { display: block; margin-bottom: 5px; }
        .campo input { width: 100%; padding: 8px; box-sizing: border-box; }
        .errores { color: red; font-size: 0.9em; }
        button { padding: 10px 15px; background-color: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <div class="contenedor-formulario">
        <h2>Formulario de Registro</h2>

        {{-- Nota: Mostramos errores de validacion si existen --}}
        @if ($errors->any())
            <div class="errores">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Nota: El formulario envia datos a la ruta /registro usando el metodo POST --}}
        <form action="/registro" method="POST">
            @csrf {{-- Nota: Directiva obligatoria de Laravel para proteccion CSRF --}}

            <div class="campo">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required> {{-- Nota: old() para mantener el valor si hay error --}}
                {{-- @error('nombre') <div class="errores">{{ $message }}</div> @enderror --}} {{-- Podemos mostrar errores por campo o todos juntos arriba --}}
            </div>

             <div class="campo">
                <label for="documento_identidad">Documento de Identidad:</label>
                <input type="text" id="documento_identidad" name="documento_identidad" value="{{ old('documento_identidad') }}" required>
            </div>

            <div class="campo">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="campo">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="campo">
                <label for="rol">Selecciona tu Rol:</label>
                <select id="rol" name="rol" required>
                    <option value="">-- Seleccionar Rol --</option> {{-- Opcion por defecto --}}
                    <option value="deportista" {{ old('rol') == 'deportista' ? 'selected' : '' }}>Deportista</option>
                    <option value="nutricionista" {{ old('rol') == 'nutricionista' ? 'selected' : '' }}>Nutricionista</option>
                    <option value="administrador" {{ old('rol') == 'administrador' ? 'selected' : '' }}>Administrador</option>
                </select>
                {{-- Nota: old('rol') mantiene la seleccion si la validacion falla --}}
            </div>

            <div class="campo">
                <label for="password_confirmation">Confirmar Contraseña:</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required> {{-- Nota: Campo necesario para la regla 'confirmed' --}}
            </div>

            <button type="submit">Registrarse</button>
        </form>

        <p>¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia Sesión aquí</a>.</p>
    </div>

</body>
</html>