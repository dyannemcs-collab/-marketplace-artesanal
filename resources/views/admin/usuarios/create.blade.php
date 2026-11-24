
@extends('layouts.app')

@section('titulo', 'Crear cuenta - ArteRaíz')

@section('contenido')
    <!-- Aquí va el formulario o tabla con las mismas clases CSS de login -->

<section class="bienvenida">

    <h1>Registrar nuevo usuario</h1>

    <p>
        Formulario demostrativo del Hito 1.
        No guarda información en la base de datos.
    </p>

    <form action="#" method="POST" class="formulario">
        @csrf

        <label for="nombre">Nombre completo</label>
        <input type="text"
               id="nombre"
               name="nombre"
               value="{{ old('nombre') }}"
               required>
        @error('nombre')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="email">Correo electrónico</label>
        <input type="email"
               id="email"
               name="email"
               value="{{ old('email') }}"
               required>
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="rol">Tipo de usuario</label>
        <select id="rol" name="rol" required>
            <option value="">Seleccione un rol</option>

            @foreach($roles as $rol)
                <option value="{{ $rol }}"
                    @selected(old('rol') === $rol)>
                    {{ ucfirst($rol) }}
                </option>
            @endforeach
        </select>
        @error('rol')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="estado">Estado</label>
        <select id="estado" name="estado" required>
            <option value="activo">Activo</option>
            <option value="inactivo">Inactivo</option>
        </select>
        @error('estado')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="password">Contraseña</label>
        <input type="password"
               id="password"
               name="password"
               minlength="8"
               required>
        @error('password')
            <p class="error">{{ $message }}</p>
        @enderror

        <p>
            Este formulario todavía no crea usuarios.
        </p>

        <button type="button" class="boton">
            Guardar (próximamente)
        </button>

    </form>

</section>

@endsection
