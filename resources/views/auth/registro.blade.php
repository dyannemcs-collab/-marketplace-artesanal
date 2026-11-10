<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Registro - ArteRaíz</title>
</head>
<body>

<h1>ArteRaíz</h1>
<h2>Crear una cuenta</h2>

<form method="POST"
      action="{{ route('registro.guardar') }}">

    @csrf

    <label>Nombre completo</label>
    <input type="text"
           name="name"
           value="{{ old('name') }}"
           required>

    @error('name')
        <p>{{ $message }}</p>
    @enderror

    <label>Correo electrónico</label>
    <input type="email"
           name="email"
           value="{{ old('email') }}"
           required>

    @error('email')
        <p>{{ $message }}</p>
    @enderror

    <label>Contraseña</label>
    <input type="password"
           name="password"
           required>

    @error('password')
        <p>{{ $message }}</p>
    @enderror

    <label>Confirmar contraseña</label>
    <input type="password"
           name="password_confirmation"
           required>

    <button type="submit">Registrarme</button>
</form>

<p>
    ¿Ya tienes una cuenta?
    <a href="{{ route('login') }}">
        Iniciar sesión
    </a>
</p>

</body>
</html>
