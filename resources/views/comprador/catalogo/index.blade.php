@extends('layouts.app')

@section('titulo', 'Catálogo - ArteRaíz')

@section('contenido')

<section class="bienvenida">

    <h1>Catálogo de productos artesanales</h1>
    <p>Descubre productos reales elaborados por artesanos y emprendedores.</p>

    @if (session('success'))
        <div class="alerta-exito" style="color: #065f46; background: #d1fae5; border: 1px solid #34d399; padding: 12px; border-radius: 6px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('comprador.solicitud') }}" class="boton">
        Realizar solicitud de compra
    </a>

</section>

<div style="overflow-x: auto; margin-top: 20px;">

    <table class="tabla-productos" style="width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden;">

        <thead>
            <tr style="background-color: #2f5d3a; color: #ffffff; text-align: left;">
                <th style="padding: 12px;">ID</th>
                <th style="padding: 12px;">Producto</th>
                <th style="padding: 12px;">Categoría</th>
                <th style="padding: 12px;">Precio</th>
                <th style="padding: 12px;">Stock</th>
                <th style="padding: 12px;">Artesano</th>
            </tr>
        </thead>

        <tbody>

            @forelse($productos as $producto)
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 12px;">{{ $producto->id }}</td>
                    <td style="padding: 12px;"><strong>{{ $producto->nombre }}</strong></td>
                    <td style="padding: 12px;">{{ $producto->categoria }}</td>
                    <td style="padding: 12px;">S/ {{ number_format($producto->precio, 2) }}</td>
                    <td style="padding: 12px;">{{ $producto->stock }}</td>
                    <td style="padding: 12px;">{{ $producto->artesano->name ?? 'Artesano ArteRaíz' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">
                        Aún no hay productos publicados en el catálogo. Inicia sesión como <strong>Vendedor</strong> para registrar productos.
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>

</div>

@endsection
