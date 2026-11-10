<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vendedor - ArteRaíz</title>
</head>
<body>

    <h1>ArteRaíz - Panel del Vendedor</h1>

    <h2>Bienvenido, {{ auth()->user()->name }}</h2>

    <nav>
        <a href="{{ route('inicio') }}">Inicio</a> |
        <a href="{{ route('vendedor.tienda') }}">Mi tienda</a> |
        <a href="{{ route('vendedor.productos') }}">Mis productos</a> |
        <a href="{{ route('vendedor.pedidos') }}">Pedidos</a> |
        <a href="{{ route('vendedor.metricas') }}">Métricas</a>
    </nav>

    <hr>

    <h3>Administración de tienda</h3>
    <p>Gestiona tu emprendimiento artesanal desde aquí.</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>

</body>
</html>
