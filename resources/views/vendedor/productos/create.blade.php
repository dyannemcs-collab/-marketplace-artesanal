@extends('layouts.app')

@section('titulo', 'Registrar producto - ArteRaíz')

@section('contenido')

<section class="bienvenida">

    <h1>Registrar producto artesanal</h1>
    <p>Completa los datos del producto para publicarlo en el catálogo.</p>

    @if ($errors->any())
        <div class="alerta-error" style="color: #b91c1c; background: #fee2e2; padding: 12px; border-radius: 6px; margin-bottom: 15px;">
            <strong>Por favor corrige los siguientes errores:</strong>
            <ul style="margin: 5px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vendedor.productos.guardar') }}" method="POST" class="formulario">
        @csrf

        <div class="campo">
            <label for="nombre">Nombre del producto</label>
            <input type="text"
                   id="nombre"
                   name="nombre"
                   value="{{ old('nombre') }}"
                   placeholder="Ej. Tejido tradicional a mano"
                   required>
            @error('nombre')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="categoria">Categoría</label>
            <select id="categoria" name="categoria" required>
                <option value="">Seleccione una categoría</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria }}" @selected(old('categoria') === $categoria)>
                        {{ $categoria }}
                    </option>
                @endforeach
            </select>
            @error('categoria')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="precio">Precio (S/)</label>
            <input type="number"
                   id="precio"
                   name="precio"
                   min="0.01"
                   step="0.01"
                   value="{{ old('precio') }}"
                   placeholder="0.00"
                   required>
            @error('precio')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="stock">Stock disponible</label>
            <input type="number"
                   id="stock"
                   name="stock"
                   min="0"
                   value="{{ old('stock') }}"
                   placeholder="10"
                   required>
            @error('stock')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion"
                      name="descripcion"
                      rows="4"
                      placeholder="Describe los materiales y detalles de elaboración">{{ old('descripcion') }}</textarea>
            @error('descripcion')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div style="display: flex; gap: 10px; margin-top: 15px;">
            <button type="submit" class="boton">
                Guardar producto
            </button>
            <a href="{{ route('vendedor.productos') }}" class="boton" style="background-color: #6b7280; text-decoration: none;">
                Cancelar
            </a>
        </div>

    </form>

</section>

@endsection
