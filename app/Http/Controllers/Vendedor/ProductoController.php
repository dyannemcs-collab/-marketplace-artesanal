<?php

namespace App\Http\Controllers\Vendedor;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Solicitud;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function index(): View
    {
        $productos = Producto::where('user_id', auth()->id())
            ->latest()
            ->get();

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

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => 'required|string|min:3|max:120',
            'categoria' => 'required|string|max:60',
            'precio' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'descripcion' => 'nullable|string|max:500',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'categoria.required' => 'Selecciona una categoría.',
            'precio.required' => 'Ingresa un precio válido.',
            'precio.min' => 'El precio debe ser mayor a 0.',
            'stock.required' => 'Indica el stock disponible.',
            'imagen.image' => 'El archivo debe ser una imagen válida (JPG, PNG o WEBP).',
            'imagen.max' => 'La imagen no debe superar los 2 MB.',
        ]);

        $rutaImagen = null;
        if ($request->hasFile('imagen')) {
            $archivo = $request->file('imagen');
            $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();
            $archivo->move(public_path('imagenes/productos'), $nombreArchivo);
            $rutaImagen = 'imagenes/productos/' . $nombreArchivo;
        }

        Producto::create([
            'nombre' => $datos['nombre'],
            'categoria' => $datos['categoria'],
            'precio' => $datos['precio'],
            'stock' => $datos['stock'],
            'descripcion' => $datos['descripcion'] ?? '',
            'imagen' => $rutaImagen,
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('vendedor.productos')
            ->with('success', '¡Producto artesanal registrado correctamente!');
    }

    public function pedidosRecibidos(): View
    {
        $pedidos = Solicitud::with(['producto', 'comprador'])
            ->whereHas('producto', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('vendedor.pedidos', compact('pedidos'));
    }

    public function actualizarEstadoPedido(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'estado' => 'required|in:Pendiente,Enviado,Entregado',
        ]);

        $pedido = Solicitud::findOrFail($id);
        $pedido->estado = $request->estado;
        $pedido->save();

        return redirect()
            ->route('vendedor.pedidos')
            ->with('success', 'Estado del pedido actualizado correctamente.');
    }

    public function miTienda(): View
    {
        $vendedor = auth()->user();
        $totalProductos = Producto::where('user_id', $vendedor->id)->count();
        $stockTotal = Producto::where('user_id', $vendedor->id)->sum('stock');
        $pedidosRecibidos = Solicitud::whereHas('producto', function ($query) use ($vendedor) {
            $query->where('user_id', $vendedor->id);
        })->count();

        $ultimosProductos = Producto::where('user_id', $vendedor->id)
            ->latest()
            ->take(3)
            ->get();

        return view('vendedor.tienda', compact(
            'vendedor',
            'totalProductos',
            'stockTotal',
            'pedidosRecibidos',
            'ultimosProductos'
        ));
    }
}
