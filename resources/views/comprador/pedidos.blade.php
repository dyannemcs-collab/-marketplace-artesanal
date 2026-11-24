@extends('layouts.app')

@section('titulo', 'Mis pedidos - ArteRaíz')

@section('contenido')
<section class="bienvenida">
    <h1>Mis pedidos realizados</h1>
    <p>Consulta en tiempo real el estado de tus solicitudes y compras artesanales.</p>

    @if (session('success'))
        <div class="alerta-exito" style="color: #065f46; background: #d1fae5; border: 1px solid #34d399; padding: 12px; border-radius: 6px; margin-top: 10px;">
            {{ session('success') }}
        </div>
    @endif
</section>

<div style="overflow-x: auto; margin-top: 20px;">
    <table class="tabla-productos" style="width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden;">
        <thead>
            <tr style="background-color: #2f5d3a; color: #ffffff; text-align: left;">
                <th style="padding: 12px;">N.º Pedido</th>
                <th style="padding: 12px;">Producto</th>
                <th style="padding: 12px;">Cantidad</th>
                <th style="padding: 12px;">Total</th>
                <th style="padding: 12px;">Entrega / Detalle</th>
                <th style="padding: 12px;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pedidos as $pedido)
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 12px;">#{{ $pedido->id }}</td>
                    <td style="padding: 12px;"><strong>{{ $pedido->producto->nombre ?? 'Producto' }}</strong></td>
                    <td style="padding: 12px;">{{ $pedido->cantidad }}</td>
                    <td style="padding: 12px;">S/ {{ number_format(($pedido->producto->precio ?? 0) * $pedido->cantidad, 2) }}</td>
                    <td style="padding: 12px;">{{ $pedido->detalle }}</td>
                    <td style="padding: 12px;">
                        <span style="padding: 4px 10px; border-radius: 12px; font-weight: bold; background: #fef3c7; color: #92400e;">
                            {{ $pedido->estado }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">
                        Aún no has realizado ningún pedido. Ve al <a href="{{ route('comprador.catalogo') }}">Catálogo</a> para solicitar una artesanía.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

