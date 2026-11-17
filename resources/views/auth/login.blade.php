
@extends('layouts.app')

@section('titulo', 'Iniciar sesión - ArteRaíz')

@section('contenido')

<div class="tarjeta formulario-login">

    <h1>Bienvenido a ArteRaíz</h1>

    <p>Ingresa a tu cuenta para continuar.</p>

    <form method="POST" action="{{ route('login.procesar') }}" class="formulario">

        @csrf

        <label for="email">Correo electrónico</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Ingresa tu correo electrónico"
            required
        >

        <label for="password">Contraseña</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Ingresa tu contraseña"
            required
        >

        @error('email')
            <p class="mensaje-error">{{ $message }}</p>
        @enderror

        <button type="submit" class="boton">
            Iniciar sesión
        </button>

    </form>

    <p>
        ¿Todavía no tienes una cuenta?
        <a href="{{ route('register') }}">Regístrate aquí</a>
    </p>

</div>

@endsection
