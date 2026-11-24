
@extends('layouts.app')

@section('titulo', 'Gestión de usuarios - ArteRaíz')

@section('contenido')


<section class="bienvenida">

    <h1>Gestión de usuarios</h1>

    <p>
        Panel administrativo de ArteRaíz.
        Los datos mostrados son de ejemplo.
    </p>

    <a href="{{ route('admin.usuarios.crear') }}"
       class="boton">
        + Nuevo usuario
    </a>

</section>

<div style="overflow-x: auto;">

    <table class="tabla-productos">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>

            @foreach($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario['id'] }}</td>
                    <td>{{ $usuario['nombre'] }}</td>
                    <td>{{ $usuario['email'] }}</td>
                    <td>{{ ucfirst($usuario['rol']) }}</td>
                    <td>{{ $usuario['estado'] }}</td>
                </tr>
            @endforeach

        </tbody>

    </table>

</div>

@endsection
