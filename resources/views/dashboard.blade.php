<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Dashboard - ArteRaíz</title>
</head>
<body>

<h1>Panel de ArteRaíz</h1>

<h2>
    Bienvenido, {{ auth()->user()->name }}
</h2>

<p>
    Has iniciado sesión correctamente.
</p>

<form method="POST"
      action="{{ route('logout') }}">
    @csrf

    <button type="submit">
        Cerrar sesión
    </button>
</form>

</body>
</html>
