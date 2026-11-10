<?php

namespace App\Http\Controllers\Vendedor;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function index(): View
    {
        $productos = [
            [
                'id' => 1,
                'nombre' => 'Collar artesanal',
                'categoria' => 'Joyería',
                'precio' => 35.00,
                'stock' => 12,
                'estado' => 'Disponible',
            ],
            [
                'id' => 2,
                'nombre' => 'Bolso tejido a mano',
                'categoria' => 'Textiles',
                'precio' => 85.00,
                'stock' => 5,
                'estado' => 'Disponible',
            ],
            [
                'id' => 3,
                'nombre' => 'Jarrón de cerámica',
                'categoria' => 'Cerámica',
                'precio' => 60.00,
                'stock' => 0,
                'estado' => 'Agotado',
            ],
        ];

        return view('vendedor.productos.index', compact('productos'));
    }

    public function create(): View
    {
        $categorias = [
            'Joyería',
            'Textiles',
            'Cerámica',
            'Decoración',
            'Accesorios',
        ];

        return view('vendedor.productos.create', compact('categorias'));
    }
}
