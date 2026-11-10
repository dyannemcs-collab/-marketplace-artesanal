<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        // Datos estáticos para el Hito 1
        $usuarios = [
            [
                'id' => 1,
                'nombre' => 'María López',
                'email' => 'maria@ejemplo.test',
                'rol' => 'comprador',
                'estado' => 'Activo',
            ],
            [
                'id' => 2,
                'nombre' => 'Carlos Pérez',
                'email' => 'carlos@ejemplo.test',
                'rol' => 'vendedor',
                'estado' => 'Activo',
            ],
            [
                'id' => 3,
                'nombre' => 'Ana Torres',
                'email' => 'ana@ejemplo.test',
                'rol' => 'administrador',
                'estado' => 'Activo',
            ],
        ];

        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create(): View
    {
        $roles = [
            'comprador',
            'vendedor',
            'administrador',
        ];

        return view('admin.usuarios.create', compact('roles'));
    }
}
