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
    <title>Login</title>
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
        <h2>Inicio de Sesión</h2>

        {{-- Nota: Mostramos errores de validacion o de autenticacion --}}
         @if ($errors->any())
            <div class="errores">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Nota: El formulario envia datos a la ruta /login usando el metodo POST --}}
        <form action="/login" method="POST">
            @csrf {{-- Nota: Directiva obligatoria de Laravel para proteccion CSRF --}}

            <div class="campo">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus> {{-- Nota: autofocus para que el cursor este ahi al cargar --}}
            </div>

            <div class="campo">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>

            {{-- Nota: Puedes añadir un checkbox para "Recordarme" si quieres implementar esa funcionalidad mas adelante --}}
            {{-- <div class="campo">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Recordarme</label>
            </div> --}}


            <button type="submit">Iniciar Sesión</button>
        </form>

        <p>¿No tienes una cuenta? <a href="{{ route('registro') }}">Regístrate aquí</a>.</p>
    </div>

</body>
</html>