@extends('layouts.app')

@section('titulo', 'Solicitud de compra - ArteRaíz')

@section('contenido')

<section class="bienvenida">

    <h1>Solicitud de compra</h1>
    <p>Completa el formulario para registrar tu solicitud de compra artesanal.</p>

    @if ($errors->any())
        <div class="alerta-error" style="color: #b91c1c; background: #fee2e2; padding: 12px; border-radius: 6px; margin-bottom: 15px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('comprador.solicitud.guardar') }}" method="POST" class="formulario">
        @csrf

        <div class="campo">
            <label for="producto_id">Producto</label>
            <select id="producto_id" name="producto_id" required>
                <option value="">Seleccione un producto</option>
                @foreach($productos as $producto)
                    <option value="{{ $producto->id }}" @selected(old('producto_id') == $producto->id)>
                        {{ $producto->nombre }} - S/ {{ number_format($producto->precio, 2) }} (Stock: {{ $producto->stock }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <label for="cantidad">Cantidad</label>
            <input type="number" id="cantidad" name="cantidad" min="1" value="{{ old('cantidad', 1) }}" required>
        </div>

        <div class="campo">
            <label for="detalle">Dirección de entrega, teléfono y observaciones</label>
            <textarea id="detalle" name="detalle" rows="4" placeholder="Escribe tu dirección de entrega, teléfono de contacto y detalles adicionales" required>{{ old('detalle') }}</textarea>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 15px;">
            <button type="submit" class="boton">
                Enviar solicitud
            </button>
            <a href="{{ route('comprador.catalogo') }}" class="boton" style="background-color: #6b7280; text-decoration: none;">
                Cancelar
            </a>
        </div>

    </form>

</section>

@endsection
