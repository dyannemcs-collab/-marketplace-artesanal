<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Panel del Comprador - ArteRaíz</title>

    <link rel="stylesheet"
          href="{{ asset('css/estilos.css') }}">
</head>
<body>

<header class="encabezado">

    <div class="logo">🌿 ArteRaíz</div>

    <nav class="navegacion">
        <a href="{{ route('inicio') }}">Inicio</a>
        <a href="{{ route('comprador.catalogo') }}">Catálogo</a>
        <a href="{{ route('comprador.carrito') }}">Carrito</a>
        <a href="{{ route('comprador.pedidos') }}">Mis pedidos</a>

        <form method="POST"
              action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="boton boton-salir">
                Cerrar sesión
            </button>
        </form>
    </nav>

</header>

<main class="contenedor">

    <section class="bienvenida">
        <h1>
            ¡Bienvenido,
            {{ auth()->user()->name }}!
        </h1>

        <p>
            Descubre productos únicos elaborados
            por artesanos y emprendedores.
        </p>
    </section>

    <section class="tarjetas">

        <article class="tarjeta">
            <h3>🛍️ Catálogo artesanal</h3>
            <p>
                Explora nuestros productos
                hechos a mano.
            </p>
            <a class="boton"
               href="{{ route('comprador.catalogo') }}">
                Ver catálogo
            </a>
        </article>

        <article class="tarjeta">
            <h3>🛒 Mi carrito</h3>
            <p>
                Revisa los productos
                que deseas comprar.
            </p>
            <a class="boton"
               href="{{ route('comprador.carrito') }}">
                Ver carrito
            </a>
        </article>

        <article class="tarjeta">
            <h3>📦 Mis pedidos</h3>
            <p>
                Consulta el estado
                de tus pedidos.
            </p>
            <a class="boton"
               href="{{ route('comprador.pedidos') }}">
                Ver pedidos
            </a>
        </article>

    </section>

</main>

<footer class="pie">
    <p>
        © 2026 ArteRaíz -
        Marketplace de Productos Artesanales
    </p>
</footer>

</body>
</html>
