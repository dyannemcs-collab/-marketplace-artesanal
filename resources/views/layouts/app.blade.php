<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('titulo', 'ArteRaíz')</title>

    <link rel="stylesheet"
          href="{{ asset('css/estilos.css') }}">
</head>

<body>

<header class="encabezado">

    <div class="logo">
        🌿 ArteRaíz
    </div>

    <nav class="navegacion">

        <a href="{{ route('inicio') }}">
            Inicio
        </a>

        @auth

            @if(auth()->user()->rol === 'comprador')

                <a href="{{ route('comprador.dashboard') }}">
                    Mi panel
                </a>

                <a href="{{ route('comprador.catalogo') }}">
                    Catálogo
                </a>

                <a href="{{ route('comprador.carrito') }}">
                    Carrito
                </a>

                <a href="{{ route('comprador.pedidos') }}">
                    Mis pedidos
                </a>

            @elseif(auth()->user()->rol === 'vendedor')

                <a href="{{ route('vendedor.dashboard') }}">
                    Mi panel
                </a>

                <a href="{{ route('vendedor.tienda') }}">
                    Mi tienda
                </a>

                <a href="{{ route('vendedor.productos') }}">
                    Mis productos
                </a>

                <a href="{{ route('vendedor.productos.crear') }}">
                    Registrar producto
                </a>

                <a href="{{ route('vendedor.pedidos') }}">
                    Pedidos
                </a>

            @elseif(auth()->user()->rol === 'administrador')

                <a href="{{ route('admin.dashboard') }}">
                    Mi panel
                </a>

                <a href="{{ route('admin.usuarios') }}">
                    Usuarios
                </a>

                <a href="{{ route('admin.categorias') }}">
                    Categorías
                </a>

                <a href="{{ route('admin.reportes') }}">
                    Reportes
                </a>

            @endif

            <form method="POST"
                  action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="boton boton-salir">
                    Cerrar sesión
                </button>
            </form>

        @else

            <a href="{{ route('login') }}">
                Iniciar sesión
            </a>

            <a href="{{ route('register') }}">
                Registrarse
            </a>

        @endauth

    </nav>

</header>

<main class="contenedor">

    @yield('contenido')

</main>

<footer class="pie">
    <p>
        © 2026 ArteRaíz -
        Marketplace de Productos Artesanales
    </p>
</footer>

</body>
</html>
