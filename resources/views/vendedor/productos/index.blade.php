@extends('layouts.app')

@section('titulo', 'Mis productos - ArteRaíz')

@section('contenido')
<section class="bienvenida">
    <h1>Mis productos artesanales</h1>
    <p>Gestiona el inventario real de los productos publicados en tu tienda.</p>

    @if (session('success'))
        <div class="alerta-exito" style="color: #065f46; background: #d1fae5; border: 1px solid #34d399; padding: 12px; border-radius: 6px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('vendedor.productos.crear') }}" class="boton">+ Registrar producto</a>
</section>

<div style="overflow-x: auto; margin-top: 20px;">
    <table class="tabla-productos" style="width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden;">
        <thead>
            <tr style="background-color: #2f5d3a; color: #ffffff; text-align: left;">
                <th style="padding: 12px;">ID</th>
                <th style="padding: 12px;">Imagen</th>
                <th style="padding: 12px;">Producto</th>
                <th style="padding: 12px;">Categoría</th>
                <th style="padding: 12px;">Precio</th>
                <th style="padding: 12px;">Stock</th>
                <th style="padding: 12px;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $producto)
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 12px;">{{ $producto->id }}</td>
                    <td style="padding: 12px;">
                        @if($producto->imagen)
                            <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
                        @else
                            <span style="color: #9ca3af; font-size: 0.85rem;">Sin foto</span>
                        @endif
                    </td>
                    <td style="padding: 12px;"><strong>{{ $producto->nombre }}</strong></td>
                    <td style="padding: 12px;">{{ $producto->categoria }}</td>
                    <td style="padding: 12px;">S/ {{ number_format($producto->precio, 2) }}</td>
                    <td style="padding: 12px;">{{ $producto->stock }}</td>
                    <td style="padding: 12px;">
                        @if($producto->stock > 0)
                            <span style="color: #065f46; font-weight: bold;">Disponible</span>
                        @else
                            <span style="color: #b91c1c; font-weight: bold;">Agotado</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px;">Aún no tienes productos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
