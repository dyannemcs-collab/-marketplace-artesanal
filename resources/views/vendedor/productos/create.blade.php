
@extends('layouts.app')

@section('titulo', 'Registrar producto - ArteRaíz')

@section('contenido')

<section class="bienvenida">

    <h1>Registrar producto artesanal</h1>

    <p>
        Completa los datos del producto.
        Este formulario es demostrativo.
    </p>

    <form action="#" method="POST" class="formulario">
        @csrf

        <label for="nombre">Nombre del producto</label>

        <input type="text"
               id="nombre"
               name="nombre"
               value="{{ old('nombre') }}"
               required>

        @error('nombre')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="categoria">Categoría</label>

        <select id="categoria"
                name="categoria"
                required>

            <option value="">
                Seleccione una categoría
            </option>

            @foreach($categorias as $categoria)

                <option value="{{ $categoria }}"
                    @selected(old('categoria') === $categoria)>
                    {{ $categoria }}
                </option>

            @endforeach

        </select>

        @error('categoria')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="precio">Precio (S/)</label>

        <input type="number"
               id="precio"
               name="precio"
               min="0.01"
               step="0.01"
               value="{{ old('precio') }}"
               required>

        @error('precio')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="stock">Stock disponible</label>

        <input type="number"
               id="stock"
               name="stock"
               min="0"
               value="{{ old('stock') }}"
               required>

        @error('stock')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="descripcion">Descripción</label>

        <textarea id="descripcion"
                  name="descripcion"
                  rows="4">{{ old('descripcion') }}</textarea>

        @error('descripcion')
            <p class="error">{{ $message }}</p>
        @enderror

        <p>
            Los datos todavía no se guardan
            en la base de datos.
        </p>

        <button type="button" class="boton">
            Guardar (próximamente)
        </button>

    </form>

</section>

@endsection
