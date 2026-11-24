@extends('layouts.app')

@section('titulo', 'Panel del Vendedor - ArteRaíz')

@section('contenido')

<section class="bienvenida">
    <h1>¡Bienvenido, {{ auth()->user()->name }}!</h1>
    <p>Gestiona tu tienda, publica tus productos artesanales y revisa los pedidos de tus clientes.</p>
</section>

<section class="tarjetas">

    <div class="tarjeta">
        <h3>🧺 Mis productos</h3>
        <p>Consulta y administra el inventario de tus artesanías publicadas.</p>
        <a href="{{ route('vendedor.productos') }}" class="boton">Ver productos</a>
    </div>

    <div class="tarjeta">
        <h3>➕ Registrar producto</h3>
        <p>Publica una nueva pieza artesanal en el catálogo de ArteRaíz.</p>
        <a href="{{ route('vendedor.productos.crear') }}" class="boton">Nuevo producto</a>
    </div>

    <div class="tarjeta">
        <h3>📦 Pedidos recibidos</h3>
        <p>Revisa las solicitudes y compras realizadas por los clientes.</p>
        <a href="{{ route('vendedor.pedidos') }}" class="boton">Ver pedidos</a>
    </div>

</section>

@endsection
