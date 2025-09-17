<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Información - Deportista</title>
    {{-- Link al archivo CSS basico --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <h1>Actualizar Información Personal (Deportista)</h1>

    {{-- Nota: El formulario usa el metodo POST y envia los datos a la ruta nombrada 'deportista.actualizar_info.guardar' --}}
    <form action="{{ route('deportista.actualizar_info.guardar') }}" method="POST"> {{-- ¡Action actualizado! --}}
        @csrf {{-- Proteccion CSRF --}}
        {{-- No necesitamos <input type="hidden" name="_method" value="PUT"> porque usamos POST, como define la ruta --}}

        <h2>Tus Datos Actuales</h2>

         {{-- Nota: Mostrar errores de validacion si los hay --}}
        @if ($errors->any())
            <div class="alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Nota: Mostrar mensajes de sesion flash (ej: Informacion actualizada!) --}}
         @if (session('success'))
             <div class="alert-success">
                 <p>{{ session('success') }}</p>
             </div>
         @endif


        <div class="campo">
            <label for="nombre">Nombre Completo:</label>
            {{-- old() para mantener el valor si falla la validacion, o $usuario->nombre para el valor actual --}}
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $usuario->nombre) }}" required>
        </div>

        <div class="campo">
            <label for="documento_identidad">Documento de Identidad:</label>
            {{-- old() o $usuario->documento_identidad --}}
            <input type="text" id="documento_identidad" name="documento_identidad" value="{{ old('documento_identidad', $usuario->documento_identidad) }}" required>
        </div>

        <div class="campo">
            <label for="email">Email:</label>
            {{-- old() o $usuario->email --}}
            <input type="email" id="email" name="email" value="{{ old('email', $usuario->email) }}" required>
        </div>

         {{-- Nota: El rol no deberia ser editable aqui --}}
         <div class="campo">
             <label for="rol">Rol:</label>
             <input type="text" id="rol" name="rol" value="{{ $usuario->rol }}" disabled> {{-- Mostrar el rol, pero deshabilitado para edicion --}}
         </div>


        <div class="campo">
            <label for="altura_metros">Altura (metros):</label>
             {{-- old() o $usuario->altura_metros ?? '' (?? '' por si es null) --}}
             {{-- step="0.01" y min="0" para consistencia, aunque son opcionales (nullable) --}}
            <input type="number" id="altura_metros" name="altura_metros" value="{{ old('altura_metros', $usuario->altura_metros ?? '') }}" step="0.01" min="0">
        </div>

        <div class="campo">
            <label for="peso_kilogramos">Peso (kilogramos):</label>
            {{-- old() o $usuario->peso_kilogramos ?? '' --}}
            {{-- step="0.1" y min="0" para consistencia, aunque son opcionales (nullable) --}}
            <input type="number" id="peso_kilogramos" name="peso_kilogramos" value="{{ old('peso_kilogramos', $usuario->peso_kilogramos ?? '') }}" step="0.1" min="0">
        </div>

         <div class="campo">
             <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
             {{-- old() o $usuario->fecha_nacimiento --}}
             {{-- Carbon\Carbon::parse($usuario->fecha_nacimiento)->format('Y-m-d') si $usuario->fecha_nacimiento es un string de fecha --}}
             {{-- $usuario->fecha_nacimiento es un objeto Carbon si el campo esta en $casts del modelo User ('fecha_nacimiento' => 'date') --}}
             <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $usuario->fecha_nacimiento ? $usuario->fecha_nacimiento->format('Y-m-d') : '') }}">
         </div>


        {{-- TODO: Descomentar y actualizar action si implementamos guardar --}}
        {{-- <button type="submit">Guardar Cambios</button> --}}
        {{-- <p style="text-align: center;">*Funcionalidad de guardar pendiente*</p> --}}

        {{-- ¡Descomentamos el botón de guardar! --}}
         <button type="submit">Guardar Cambios</button> {{-- ¡Botón implementado! --}}


    </form>

    <hr>

    {{-- Enlace para regresar al menu principal del deportista --}}
    <p><a href="{{ route('deportista.menu') }}">Regresar al Menú del Deportista</a></p>

    {{-- Nota: Pie de pagina --}}
    <footer style="text-align: center; margin-top: 40px;">
        <p>&copy; {{ date('Y') }} Asesoramiento Nutricional Deportivo</p>
    </footer>

</body>
</html>