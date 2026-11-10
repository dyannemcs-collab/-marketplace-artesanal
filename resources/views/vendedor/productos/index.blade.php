
@extends('layouts.app')

@section('titulo', 'Mis productos - ArteRaíz')

@section('contenido')

<section class="bienvenida">

    <h1>Mis productos artesanales</h1>

    <p>
        Gestiona los productos de tu tienda.
        Los datos mostrados son de ejemplo.
    </p>

    <a href="{{ route('vendedor.productos.crear') }}"
       class="boton">
        + Registrar producto
    </a>

</section>

<div style="overflow-x: auto;">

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

            @foreach($productos as $producto)

                <tr>
                    <td>{{ $producto['id'] }}</td>
                    <td>{{ $producto['nombre'] }}</td>
                    <td>{{ $producto['categoria'] }}</td>

                    <td>
                        S/ {{ number_format($producto['precio'], 2) }}
                    </td>

                    <td>{{ $producto['stock'] }}</td>
                    <td>{{ $producto['estado'] }}</td>
                </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection
