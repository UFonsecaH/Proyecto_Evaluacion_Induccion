<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PedidoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Web routes (for views)
Route::prefix('clientes')->group(function() {
    Route::get('/', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/create', [ClientController::class, 'create'])->name('clients.create');
    Route::post('/store', [ClientController::class, 'store'])->name('clientes.store');
});

// Web routes for pedidos (for views)
Route::prefix('pedidos')->group(function() {
    Route::get('/', [PedidoController::class, 'index'])->name('pedidos.index');
    Route::get('/create/{cliente}', [PedidoController::class, 'create'])->name('pedidos.create');
    Route::post('/', [PedidoController::class, 'store'])->name('pedidos.store');
    Route::get('/{pedido}', [PedidoController::class, 'show'])->name('pedidos.show');
    Route::get('/{pedido}/edit', [PedidoController::class, 'edit'])->name('pedidos.edit');
    Route::put('/{pedido}', [PedidoController::class, 'update'])->name('pedidos.update');
    Route::delete('/{pedido}', [PedidoController::class, 'destroy'])->name('pedidos.destroy');
});

// Report web routes (for views only)
Route::prefix('reportes')->group(function() {
    Route::get('/', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
});

// API Routes - Clientes
Route::prefix('api/clientes')->group(function() {
    Route::get('/', [App\Http\Controllers\Api\ClienteController::class, 'index']);
    Route::post('/', [App\Http\Controllers\Api\ClienteController::class, 'store']);
    Route::get('/{id}', [App\Http\Controllers\Api\ClienteController::class, 'show']);
    Route::put('/{id}', [App\Http\Controllers\Api\ClienteController::class, 'update']);
    Route::delete('/{id}', [App\Http\Controllers\Api\ClienteController::class, 'destroy']);
});

// API Routes - Pedidos
Route::prefix('api/pedidos')->group(function() {
    Route::get('/', [App\Http\Controllers\Api\PedidoController::class, 'index']);
    Route::post('/', [App\Http\Controllers\Api\PedidoController::class, 'store']);
    Route::get('/{id}', [App\Http\Controllers\Api\PedidoController::class, 'show']);
    Route::put('/{id}', [App\Http\Controllers\Api\PedidoController::class, 'update']);
    Route::delete('/{id}', [App\Http\Controllers\Api\PedidoController::class, 'destroy']);
});

// API Routes - Reports
Route::prefix('api/reportes')->group(function() {
    Route::get('/clientes-mas-pedidos', [App\Http\Controllers\Api\ReportController::class, 'clientesConMasPedidos']);
    Route::get('/ventas-por-cliente', [App\Http\Controllers\Api\ReportController::class, 'ventasPorCliente']);
    Route::get('/estadisticas-pedidos', [App\Http\Controllers\Api\ReportController::class, 'estadisticasPedidos']);
    Route::get('/ventas-mensuales', [App\Http\Controllers\Api\ReportController::class, 'reporteVentasMensual']);
    Route::post('/rango-fechas', [App\Http\Controllers\Api\ReportController::class, 'reporteRangoFechas']);
});