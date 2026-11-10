<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrador - ArteRaíz</title>
</head>
<body>

    <h1>ArteRaíz - Panel Administrativo</h1>

    <h2>Bienvenido, {{ auth()->user()->name }}</h2>

    <nav>
        <a href="{{ route('inicio') }}">Inicio</a> |
        <a href="{{ route('admin.usuarios') }}">Usuarios</a> |
        <a href="{{ route('admin.categorias') }}">Categorías</a> |
        <a href="{{ route('admin.reportes') }}">Reportes</a>
    </nav>

    <hr>

    <h3>Administración del marketplace</h3>
    <p>Supervisa los usuarios y la actividad de ArteRaíz.</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>

</body>
</html>
