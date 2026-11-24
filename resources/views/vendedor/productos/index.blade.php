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

    <a href="{{ route('vendedor.productos.crear') }}" class="boton">
        + Registrar producto
    </a>

</section>

<div style="overflow-x: auto; margin-top: 20px;">

    <table class="tabla-productos">

        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>

            @forelse($productos as $producto)
                <tr>
                    <td>{{ $producto->id }}</td>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->categoria }}</td>
                    <td>S/ {{ number_format($producto->precio, 2) }}</td>
                    <td>{{ $producto->stock }}</td>
                    <td>
                        @if($producto->stock > 0)
                            <span style="color: #065f46; font-weight: bold;">Disponible</span>
                        @else
                            <span style="color: #b91c1c; font-weight: bold;">Agotado</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">
                        Aún no tienes productos registrados. Haz clic en <strong>+ Registrar producto</strong> para agregar el primero.
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>

</div>

@endsection
