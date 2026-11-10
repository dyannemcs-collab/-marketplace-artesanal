<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Iniciar sesión - ArteRaíz</title>
</head>
<body>

<h1>ArteRaíz</h1>
<h2>Iniciar sesión</h2>

<form method="POST"
      action="{{ route('login.procesar') }}">

    @csrf

    <label>Correo electrónico</label>
    <input type="email"
           name="email"
           value="{{ old('email') }}"
           required>

    <label>Contraseña</label>
    <input type="password"
           name="password"
           required>

    @error('email')
        <p>{{ $message }}</p>
    @enderror

    <button type="submit">Ingresar</button>
</form>

<p>
    ¿No tienes cuenta?
    <a href="{{ route('register') }}">
        Registrarme
    </a>
</p>

</body>
</html>
