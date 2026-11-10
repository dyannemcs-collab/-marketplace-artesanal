<?php

namespace App\Http\Controllers\Comprador;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function index(): View
    {
        // Productos estáticos: no consultamos MySQL
        $productos = [
            [
                'id' => 1,
                'nombre' => 'Collar artesanal',
                'categoria' => 'Joyería',
                'precio' => 35.00,
                'artesano' => 'Artesanías del Perú',
            ],
            [
                'id' => 2,
                'nombre' => 'Bolso tejido a mano',
                'categoria' => 'Textiles',
                'precio' => 85.00,
                'artesano' => 'Manos Creativas',
            ],
            [
                'id' => 3,
                'nombre' => 'Jarrón de cerámica',
                'categoria' => 'Cerámica',
                'precio' => 60.00,
                'artesano' => 'Arte Amazónico',
            ],
        ];

        return view('comprador.catalogo.index', compact('productos'));
    }

    public function create(): View
    {
        $productos = [
            'Collar artesanal',
            'Bolso tejido a mano',
            'Jarrón de cerámica',
        ];

        return view('comprador.catalogo.create', compact('productos'));
    }
}
