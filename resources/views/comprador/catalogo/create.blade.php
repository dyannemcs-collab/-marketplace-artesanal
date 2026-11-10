
@extends('layouts.app')

@section('titulo', 'Solicitud de compra - ArteRaíz')

@section('contenido')

<section class="bienvenida">

    <h1>Solicitud de compra</h1>

    <p>
        Completa el formulario para simular
        una solicitud de compra artesanal.
    </p>

    <form action="#" method="POST" class="formulario">
        @csrf

        <label for="producto">Producto</label>
        <select id="producto" name="producto" required>
            <option value="">Seleccione un producto</option>

            @foreach($productos as $producto)
                <option value="{{ $producto }}"
                    @selected(old('producto') === $producto)>
                    {{ $producto }}
                </option>
            @endforeach
        </select>
        @error('producto')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="cantidad">Cantidad</label>
        <input type="number"
               id="cantidad"
               name="cantidad"
               min="1"
               value="{{ old('cantidad', 1) }}"
               required>
        @error('cantidad')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="direccion">Dirección de entrega</label>
        <input type="text"
               id="direccion"
               name="direccion"
               value="{{ old('direccion') }}"
               required>
        @error('direccion')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="telefono">Teléfono de contacto</label>
        <input type="tel"
               id="telefono"
               name="telefono"
               value="{{ old('telefono') }}"
               required>
        @error('telefono')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="observaciones">Observaciones</label>
        <textarea id="observaciones"
                  name="observaciones"
                  rows="4">{{ old('observaciones') }}</textarea>
        @error('observaciones')
            <p class="error">{{ $message }}</p>
        @enderror

        <p>
            Este formulario es demostrativo.
            No registra pedidos en la base de datos.
        </p>

        <button type="button" class="boton">
            Enviar solicitud (próximamente)
        </button>
    </form>

</section>

@endsection
