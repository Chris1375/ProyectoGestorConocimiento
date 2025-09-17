<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora IMC y Plan - Deportista</title>
    {{-- Link al archivo CSS basico --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <h1>Calculadora IMC y Plan Nutricional (Deportista)</h1>

    {{-- Sección del formulario para ingresar datos --}}
    <form action="{{ route('deportista.calculadora.calcular') }}" method="POST">
        @csrf {{-- Proteccion CSRF --}}
        <h2>Ingresa tus Datos</h2>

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

         {{-- Nota: Mostrar mensajes de error pasados por el controlador (ej: division por cero, aunque la validacion lo previene) --}}
         @if (session('error'))
             <div class="alert-danger">
                 <p>{{ session('error') }}</p>
             </div>
         @endif


        <div class="campo">
            <label for="altura_metros">Altura (en metros, ej: 1.75):</label>
             {{-- old() para mantener el valor si falla la validacion o despues de calcular --}}
             {{-- $usuario->altura_metros ?? ''  muestra la altura del usuario si ya la tiene guardada, sino muestra vacio --}}
            <input type="number" id="altura_metros" name="altura_metros" value="{{ old('altura_metros', $usuario->altura_metros ?? '') }}" step="0.01" required min="0.1"> {{-- step="0.01" permite decimales, min="0.1" evita division por cero --}}
        </div>

        <div class="campo">
            <label for="peso_kilogramos">Peso (en kilogramos, ej: 70.5):</label>
             {{-- old() para mantener el valor si falla la validacion o despues de calcular --}}
             {{-- $usuario->peso_kilogramos ?? '' muestra el peso del usuario si ya lo tiene guardada, sino muestra vacio --}}
            <input type="number" id="peso_kilogramos" name="peso_kilogramos" value="{{ old('peso_kilogramos', $usuario->peso_kilogramos ?? '') }}" step="0.1" required min="0.1"> {{-- step="0.1" permite decimales, min="0.1" evita peso 0 --}}
        </div>

        <button type="submit">Calcular IMC y Ver Plan Sugerido</button> {{-- Boton para enviar el formulario --}}
    </form>

    {{-- Sección para mostrar los resultados (solo si se han pasado variables de resultado desde el controlador) --}}
    {{-- @isset() verifica si la variable existe y no es null --}}
    {{-- Estas variables ($resultado_imc, $categoria_imc, $mensaje_recomendacion, $descripcion_dieta_sugerida)
         nos llegan desde el metodo calcularImcYDieta en el DeportistaController --}}
    @isset($resultado_imc)
        <hr>
        <h2>Resultados y Sugerencia</h2>

        <div class="resultados-imc"> {{-- Puedes añadir mas estilos a esta clase en style.css --}}
            <p><strong>Tu IMC es:</strong> {{ $resultado_imc }}</p>
            <p><strong>Categoría IMC:</strong> {{ $categoria_imc ?? 'No determinada' }}</p> {{-- Muestra la categoria o 'No determinada' --}}
            {{-- Nota: Puedes quitar o dejar el mensaje de recomendacion basica segun prefieras --}}
            {{-- <p><strong>Recomendación Básica:</strong> {{ $mensaje_recomendacion ?? 'No disponible' }}</p> --}}

            {{-- SECCION PARA MOSTRAR LA DIETA SUGERIDA DE LA BASE DE DATOS --}}
            <h3>Plan Nutricional Sugerido:</h3>
            {{-- Mostramos la descripcion de la dieta que nos llego del controlador --}}
            {{-- Usamos ?? para mostrar un mensaje si la variable $descripcion_dieta_sugerida no existe o es null --}}
            {{-- Nota: Si las descripciones en la base de datos usan saltos de linea (\n) y quieres que se vean como saltos en HTML, usa nl2br --}}
            <p>{!! nl2br(e($descripcion_dieta_sugerida ?? 'No se encontró una dieta detallada para tu categoría.')) !!}</p> {{-- Usamos e() para seguridad y nl2br() para formato --}}


        </div>
    @endisset

    <hr>

    {{-- Enlace para regresar al menu principal del deportista --}}
    <p><a href="{{ route('deportista.menu') }}">Regresar al Menú del Deportista</a></p>

    {{-- Nota: Pie de pagina --}}
    <footer style="text-align: center; margin-top: 40px;">
        <p>&copy; {{ date('Y') }} Asesoramiento Nutricional Deportivo</p>
    </footer>

</body>
</html>