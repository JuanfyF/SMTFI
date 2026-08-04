<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\FacturacionController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RetencionController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\NotaVentaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
})->middleware('auth');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('clientes', ClienteController::class)->except(['show']);
    Route::resource('productos', ProductoController::class)->except(['show']);
    Route::resource('proveedores', ProveedorController::class)->except(['show']);

    Route::prefix('facturacion')->group(function () {
        Route::get('/', [FacturacionController::class, 'index'])->name('facturacion.index');
        Route::get('/create', [FacturacionController::class, 'create'])->name('facturacion.create');
        Route::post('/', [FacturacionController::class, 'store'])->name('facturacion.store');
        Route::get('/{id}', [FacturacionController::class, 'show'])->name('facturacion.show');
        Route::get('/buscar/cliente', [FacturacionController::class, 'buscarCliente'])->name('facturacion.buscar.cliente');
        Route::get('/buscar/producto', [FacturacionController::class, 'buscarProducto'])->name('facturacion.buscar.producto');
    });

    Route::prefix('inventario')->group(function () {
        Route::get('/', [InventarioController::class, 'index'])->name('inventario.index');
        Route::get('/create', [InventarioController::class, 'create'])->name('inventario.create');
        Route::post('/', [InventarioController::class, 'store'])->name('inventario.store');
        Route::get('/{id}', [InventarioController::class, 'show'])->name('inventario.show');
        Route::post('/transferencia', [InventarioController::class, 'transferencia'])->name('inventario.transferencia');
        Route::get('/buscar/producto', [InventarioController::class, 'buscarProducto'])->name('inventario.buscarProducto');
    });

    Route::prefix('catalogos')->group(function () {
        Route::get('/', [CatalogoController::class, 'index'])->name('catalogos.index');
    });

    Route::prefix('reportes')->group(function () {
        Route::get('/', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/ventas-por-fecha', [ReporteController::class, 'ventasPorFecha'])->name('reportes.ventas_fecha');
        Route::get('/ventas-por-cliente', [ReporteController::class, 'ventasPorCliente'])->name('reportes.ventas_cliente');
        Route::get('/productos-mas-vendidos', [ReporteController::class, 'productosMasVendidos'])->name('reportes.productos_vendidos');
        Route::get('/inventario-actual', [ReporteController::class, 'inventarioActual'])->name('reportes.inventario');
        Route::get('/estado-cuenta', [ReporteController::class, 'estadoCuenta'])->name('reportes.estado_cuenta');
    });

    Route::prefix('retenciones')->group(function () {
        Route::get('/', [RetencionController::class, 'index'])->name('retenciones.index');
        Route::get('/{id}', [RetencionController::class, 'show'])->name('retenciones.show');
    });

    Route::prefix('cajas')->group(function () {
        Route::get('/', [CajaController::class, 'index'])->name('cajas.index');
        Route::get('/{id}', [CajaController::class, 'show'])->name('cajas.show');
        Route::get('/asignaciones/lista', [CajaController::class, 'asignaciones'])->name('cajas.asignaciones');
        Route::get('/cuadre/{asignacionId}', [CajaController::class, 'cuadre'])->name('cajas.cuadre');
    });

    Route::prefix('notas-venta')->group(function () {
        Route::get('/', [NotaVentaController::class, 'index'])->name('notas-venta.index');
        Route::get('/{id}', [NotaVentaController::class, 'show'])->name('notas-venta.show');
    });
});
