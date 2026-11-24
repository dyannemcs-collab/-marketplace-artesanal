@extends('layouts.app')

@section('titulo', ($titulo ?? 'Módulo') . ' - ArteRaíz')

@section('contenido')
<section class="bienvenida">
    <h1>{{ $titulo ?? 'Módulo en desarrollo' }}</h1>
    <p>Este módulo forma parte del plan de expansión de ArteRaíz y se encuentra en implementación progresiva.</p>

    <div style="margin-top: 20px;">
        <a href="{{ route('dashboard') }}" class="boton" style="text-decoration: none;">
            Volver a mi panel
        </a>
    </div>
</section>
@endsection
