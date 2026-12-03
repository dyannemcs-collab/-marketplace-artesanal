@extends('layouts.app')

@section('titulo', 'Mi tienda - ArteRaíz')

@section('contenido')

<section class="bienvenida">
    <h1>🏪 Tienda de {{ $vendedor->name }}</h1>
    <p>Perfil comercial y resumen en tiempo real de tu emprendimiento artesanal en ArteRaíz.</p>
</section>

<section class="tarjetas" style="margin-top: 20px;">
    <div class="tarjeta">
        <h3>🧺 Productos publicados</h3>
        <p style="font-size: 1.8rem; font-weight: bold; color: #2f5d3a; margin: 10px 0;">{{ $totalProductos }}</p>
        <p>Artesanías registradas en tu catálogo.</p>
    </div>

    <div class="tarjeta">
        <h3>📦 Unidades en stock</h3>
        <p style="font-size: 1.8rem; font-weight: bold; color: #2f5d3a; margin: 10px 0;">{{ $stockTotal }}</p>
        <p>Piezas disponibles actualmente para venta.</p>
    </div>

    <div class="tarjeta">
        <h3>🛍️ Pedidos recibidos</h3>
        <p style="font-size: 1.8rem; font-weight: bold; color: #b45309; margin: 10px 0;">{{ $pedidosRecibidos }}</p>
        <p>Solicitudes enviadas por compradores.</p>
    </div>
</section>

<section class="bienvenida" style="margin-top: 25px;">
    <h2>Últimas artesanías publicadas</h2>
    <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-top: 15px;">
        @forelse($ultimosProductos as $item)
            <div class="tarjeta" style="flex: 1; min-width: 220px;">
                @if($item->imagen)
                    <img src="{{ asset($item->imagen) }}" alt="{{ $item->nombre }}" style="width: 100%; height: 140px; object-fit: cover; border-radius: 6px; margin-bottom: 10px;">
                @endif
                <h4>{{ $item->nombre }}</h4>
                <p><strong>S/ {{ number_format($item->precio, 2) }}</strong> · Stock: {{ $item->stock }}</p>
            </div>
        @empty
            <p>Aún no has publicado productos en tu tienda.</p>
        @endforelse
    </div>

    <div style="margin-top: 20px; display: flex; gap: 10px;">
        <a href="{{ route('vendedor.productos.crear') }}" class="boton">+ Publicar nueva artesanía</a>
        <a href="{{ route('vendedor.productos') }}" class="boton" style="background-color: #2f5d3a;">Ver inventario completo</a>
    </div>
</section>

@endsection
