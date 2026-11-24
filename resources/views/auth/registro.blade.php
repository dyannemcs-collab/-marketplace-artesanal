@extends('layouts.app')

@section('titulo', 'Crear cuenta - ArteRaíz')

@section('contenido')
<div class="tarjeta formulario-login">

    <h1>Crear una cuenta</h1>
    <p>Regístrate en ArteRaíz para comenzar.</p>

    @if ($errors->any())
        <div class="alerta-error" style="color: #b91c1c; background: #fee2e2; padding: 10px; border-radius: 6px; margin-bottom: 15px;">
            <ul style="margin: 0; padding-left: 20px; text-align: left;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('registro.guardar') }}">
        @csrf

        <div class="campo">
            <label for="name">Nombre completo</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Ingresa tu nombre completo" required>
        </div>

        <div class="campo">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Ingresa tu correo electrónico" required>
        </div>

        <div class="campo">
            <label for="rol">Tipo de cuenta</label>
            <select id="rol" name="rol" required>
                <option value="">-- Selecciona tu tipo de cuenta --</option>
                <option value="comprador" @selected(old('rol') === 'comprador')>Comprador</option>
                <option value="vendedor" @selected(old('rol') === 'vendedor')>Vendedor (Artesano)</option>
            </select>
        </div>

        <div class="campo">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres" required>
        </div>

        <div class="campo">
            <label for="password_confirmation">Confirmar contraseña</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirma tu contraseña" required>
        </div>

        <button type="submit" class="boton">
            Registrarme
        </button>
    </form>

    <p style="margin-top: 15px;">
        ¿Ya tienes una cuenta? <a href="{{ route('login') }}">Iniciar sesión</a>
    </p>

</div>
@endsection
