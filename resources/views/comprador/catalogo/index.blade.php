
@extends('layouts.app')

@section('titulo', 'Catálogo artesanal - ArteRaíz')

@section('contenido')

<section class="bienvenida">
    <h1>Catálogo de productos artesanales</h1>

    <p>
        Descubre productos elaborados por
        artesanos y emprendedores.
    </p>

    <a href="{{ route('comprador.solicitud') }}"
       class="boton">
        Realizar solicitud de compra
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
                <th>Artesano</th>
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
                    <td>{{ $producto['artesano'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
