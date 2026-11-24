<?php

namespace App\Http\Controllers\Comprador;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Solicitud;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogoController extends Controller
{
   
    public function index(): View
    {
        $productos = Producto::with('artesano')->latest()->get();

        return view('comprador.catalogo.index', compact('productos'));
    }

    
    public function create(): View
    {
        $productos = Producto::where('stock', '>', 0)->get();

        return view('comprador.catalogo.create', compact('productos'));
    }

    
    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'detalle' => 'nullable|string|max:500',
        ]);

        Solicitud::create([
            'user_id' => auth()->id(),
            'producto_id' => $datos['producto_id'],
            'cantidad' => $datos['cantidad'],
            'detalle' => $datos['detalle'] ?? '',
            'estado' => 'Pendiente',
        ]);

        return redirect()
            ->route('comprador.catalogo')
            ->with('success', '¡Solicitud registrada correctamente en la base de datos!');
    }
   
        /**
     * Muestra los pedidos reales realizados por el comprador.
     */
    public function misPedidos(): View
    {
        $pedidos = Solicitud::with('producto')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('comprador.pedidos', compact('pedidos'));
    }

}
