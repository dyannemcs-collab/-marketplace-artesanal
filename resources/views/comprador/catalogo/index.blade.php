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

    <a href="{{ route('comprador.solicitud') }}" class="boton">Realizar solicitud de compra</a>
</section>

<section class="tarjetas" style="margin-top: 20px;">
    @forelse($productos as $producto)
        <div class="tarjeta" style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                @if($producto->imagen)
                    <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px; margin-bottom: 12px;">
                @else
                    <div style="width: 100%; height: 180px; background: #e5e7eb; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #6b7280; margin-bottom: 12px;">
                        🌿 Sin imagen referencial
                    </div>
                @endif

                <span style="font-size: 0.8rem; background: #e6f4ea; color: #2f5d3a; padding: 3px 8px; border-radius: 12px; font-weight: bold;">
                    {{ $producto->categoria }}
                </span>
                <h3 style="margin: 8px 0 4px 0;">{{ $producto->nombre }}</h3>
                <p style="font-size: 0.9rem; color: #4b5563;">{{ $producto->descripcion ?: 'Producto artesanal hecho a mano.' }}</p>
            </div>

            <div style="margin-top: 12px; border-top: 1px solid #f3f4f6; padding-top: 10px;">
                <p style="margin: 0; font-size: 1.1rem; font-weight: bold; color: #2f5d3a;">S/ {{ number_format($producto->precio, 2) }}</p>
                <p style="margin: 4px 0 10px 0; font-size: 0.85rem; color: #6b7280;">
                    Artesano: {{ $producto->artesano->name ?? 'ArteRaíz' }} | Stock: {{ $producto->stock }}
                </p>
                <a href="{{ route('comprador.solicitud') }}" class="boton" style="display: block; text-align: center; text-decoration: none;">
                    Solicitar compra
                </a>
            </div>
        </div>
    @empty
        <div class="tarjeta">
            <p>Aún no hay productos publicados en el catálogo.</p>
        </div>
    @endforelse
</section>
@endsection
