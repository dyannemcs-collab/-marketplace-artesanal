<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Vendedor\ProductoController;
use App\Http\Controllers\Comprador\CatalogoController;
use App\Http\Controllers\Admin\UsuarioController;

Route::get('/', function () {
    return redirect()->route('login');
})->name('inicio');

Route::middleware('guest')->group(function () {

    Route::get('/registro', [
        AuthController::class, 'mostrarRegistro'
    ])->name('register');

    Route::post('/registro', [
        AuthController::class, 'registrar'
    ])->name('registro.guardar');

    Route::get('/login', [
        AuthController::class, 'mostrarLogin'
    ])->name('login');

    Route::post('/login', [
        AuthController::class, 'login'
    ])->middleware('throttle:5,1')->name('login.procesar');

});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {

        return match (auth()->user()->rol) {
            'comprador' => redirect()->route('comprador.dashboard'),
            'vendedor' => redirect()->route('vendedor.dashboard'),
            'administrador' => redirect()->route('admin.dashboard'),
            default => abort(403, 'Rol no autorizado'),
        };

    })->name('dashboard');

    Route::post('/logout', [
        AuthController::class, 'logout'
    ])->name('logout');

    Route::middleware('rol:comprador')->group(function () {

        Route::get('/comprador/dashboard', function () {
            return view('dashboards.comprador');
        })->name('comprador.dashboard');

        Route::get('/comprador/catalogo', [
            CatalogoController::class, 'index'
        ])->name('comprador.catalogo');

        Route::get('/comprador/solicitud', [
            CatalogoController::class, 'create'
        ])->name('comprador.solicitud');

        Route::post('/comprador/solicitud', [
            CatalogoController::class, 'store'
        ])->name('comprador.solicitud.guardar');

        Route::get('/comprador/carrito', function () {
            return view('modulos.pagina', [
                'titulo' => 'Mi carrito'
            ]);
        })->name('comprador.carrito');

        Route::get('/comprador/pedidos', [
            CatalogoController::class, 'misPedidos'
        ])->name('comprador.pedidos');

    });

    Route::middleware('rol:vendedor')->group(function () {

        Route::get('/vendedor/dashboard', function () {
            return view('dashboards.vendedor');
        })->name('vendedor.dashboard');

        Route::get('/vendedor/tienda', function () {
            return view('modulos.pagina', [
                'titulo' => 'Mi tienda'
            ]);
        })->name('vendedor.tienda');

        Route::get('/vendedor/productos', [
            ProductoController::class, 'index'
        ])->name('vendedor.productos');

        Route::get('/vendedor/productos/crear', [
            ProductoController::class, 'create'
        ])->name('vendedor.productos.crear');

        Route::post('/vendedor/productos', [
            ProductoController::class, 'store'
        ])->name('vendedor.productos.guardar');

        Route::get('/vendedor/pedidos', [
            ProductoController::class, 'pedidosRecibidos'
        ])->name('vendedor.pedidos');

        Route::post('/vendedor/pedidos/{id}/estado', [
            ProductoController::class, 'actualizarEstadoPedido'
        ])->name('vendedor.pedidos.estado');

        Route::get('/vendedor/metricas', function () {
            return view('modulos.pagina', [
                'titulo' => 'Métricas'
            ]);
        })->name('vendedor.metricas');

    });

    Route::middleware('rol:administrador')->group(function () {

        Route::get('/admin/dashboard', function () {
            return view('dashboards.administrador');
        })->name('admin.dashboard');

        Route::get('/admin/usuarios', [
            UsuarioController::class, 'index'
        ])->name('admin.usuarios');

        Route::get('/admin/usuarios/crear', [
            UsuarioController::class, 'create'
        ])->name('admin.usuarios.crear');

        Route::post('/admin/usuarios', [
            UsuarioController::class, 'store'
        ])->name('admin.usuarios.guardar');

        Route::get('/admin/categorias', function () {
            return view('modulos.pagina', [
                'titulo' => 'Categorías'
            ]);
        })->name('admin.categorias');

        Route::get('/admin/reportes', function () {
            return view('modulos.pagina', [
                'titulo' => 'Reportes'
            ]);
        })->name('admin.reportes');

    });

});
