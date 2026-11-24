@extends('layouts.app')

@section('titulo', 'Pedidos recibidos - ArteRaíz')

@section('contenido')
<section class="bienvenida">
    <h1>Pedidos recibidos</h1>
    <p>Gestiona los pedidos realizados por los clientes sobre tus productos artesanales.</p>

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
                <th style="padding: 12px;">N.º</th>
                <th style="padding: 12px;">Cliente</th>
                <th style="padding: 12px;">Producto</th>
                <th style="padding: 12px;">Cant.</th>
                <th style="padding: 12px;">Dirección y contacto</th>
                <th style="padding: 12px;">Actualizar estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pedidos as $pedido)
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 12px;">#{{ $pedido->id }}</td>
                    <td style="padding: 12px;">{{ $pedido->comprador->name ?? 'Cliente' }}</td>
                    <td style="padding: 12px;"><strong>{{ $pedido->producto->nombre ?? 'Producto' }}</strong></td>
                    <td style="padding: 12px;">{{ $pedido->cantidad }}</td>
                    <td style="padding: 12px;">{{ $pedido->detalle }}</td>
                    <td style="padding: 12px;">
                        <form action="{{ route('vendedor.pedidos.estado', $pedido->id) }}" method="POST" style="display: flex; gap: 6px;">
                            @csrf
                            <select name="estado" style="padding: 6px; border-radius: 4px; border: 1px solid #ccc;">
                                <option value="Pendiente" @selected($pedido->estado === 'Pendiente')>Pendiente</option>
                                <option value="Enviado" @selected($pedido->estado === 'Enviado')>Enviado</option>
                                <option value="Entregado" @selected($pedido->estado === 'Entregado')>Entregado</option>
                            </select>
                            <button type="submit" class="boton" style="padding: 6px 12px; font-size: 0.9rem;">Guardar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">
                        Aún no has recibido pedidos de clientes.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
