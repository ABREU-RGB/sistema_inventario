<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LibrosController;
use App\Http\Controllers\ProyectoController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/libros', [App\Http\Controllers\LibroController::class, 'index'])->name('libros.index')->middleware('auth');
Route::get('/libros/create', [App\Http\Controllers\LibroController::class, 'create'])->name('libros.create')->middleware('auth');
Route::post('/libros', [App\Http\Controllers\LibroController::class, 'store'])->name('libros.store')->middleware('auth');
Route::get('/libros/{id}/edit', [App\Http\Controllers\LibroController::class, 'edit'])->name('libros.edit')->middleware('auth');
Route::post('/libros/{id}', [App\Http\Controllers\LibroController::class, 'update'])->name('libros.update')->middleware('auth');
Route::delete('/libros/{id}', [App\Http\Controllers\LibroController::class, 'destroy'])->name('libros.destroy')->middleware('auth');

/* USUARIOS */
Route::get('/usuarios', [App\Http\Controllers\UserController::class, 'index'])->name('usuarios.index')->middleware('auth');
Route::post('/usuarios', [App\Http\Controllers\UserController::class, 'store'])->name('usuarios.store')->middleware('auth');
Route::get('/usuarios/{id}/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('usuarios.edit')->middleware('auth');
Route::post('/usuarios/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('usuarios.update')->middleware('auth');

// Route::get('/contraseña', [App\Http\Controllers\UserController::class, 'index'])->name('contraseña.index')->middleware('auth');
Route::get('/contraseña/{id}/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('contraseña.edit')->middleware('auth');
Route::post('/contraseña/{id}', [App\Http\Controllers\UserController::class, 'updatePassword'])->name('contraseña.update')->middleware('auth');

// Perfil usuario autenticado
Route::get('/usuarios/{id}', [App\Http\Controllers\UserController::class, 'show'])->name('usuarios.perfil');

//Prestamos de libros

Route::prefix('prestamo')->group(function () {
    Route::get('/', [App\Http\Controllers\PrestamoController::class, 'index'])->name('prestamo.index');
    Route::get('/create', [App\Http\Controllers\PrestamoController::class, 'create'])->name('prestamo.create');
    Route::get('/details', [App\Http\Controllers\PrestamoController::class, 'details'])->name('prestamo.details');
    Route::post('/', [App\Http\Controllers\PrestamoController::class, 'guardar'])->name('prestamo.store');
    Route::get('/{id}/edit', [App\Http\Controllers\PrestamoController::class, 'edit'])->name('prestamo.edit');
    Route::post('/{id}', [App\Http\Controllers\PrestamoController::class, 'update'])->name('prestamo.update');
    Route::post('/{id}/entregar', [App\Http\Controllers\PrestamoController::class, 'entregar'])->name('prestamo.entregar');

    //  RUTAS NUEVAS PARA EL BUSCADOR SELECT2 (AJAX)
    Route::get('/buscar-estudiantes', [App\Http\Controllers\PrestamoController::class, 'buscarEstudiantes'])->name('prestamo.buscarEstudiantes');
    Route::get('/buscar-libros', [App\Http\Controllers\PrestamoController::class, 'buscarLibros'])->name('prestamo.buscarLibros');

    Route::delete('/{id}', [App\Http\Controllers\PrestamoController::class, 'destroy'])->name('prestamo.destroy');
    Route::get('/reporte', [App\Http\Controllers\PrestamoController::class, 'reporte'])->name('prestamo.reporte');
    Route::get('/reporte-excel', [App\Http\Controllers\PrestamoController::class, 'reporteExcel'])->name('prestamo.reporteExcel');
})->middleware('auth');
// productos


//Rutas de vehiculos :

Route::get('/vehiculos', [App\Http\Controllers\VehiculoController::class, 'index'])->name('vehiculos.index')->middleware('auth');
Route::get('/vehiculos/create', [App\Http\Controllers\VehiculoController::class, 'create'])->name('vehiculos.create')->middleware('auth');
Route::post('/vehiculos', [App\Http\Controllers\VehiculoController::class, 'store'])->name('vehiculos.store')->middleware('auth');

// Rutas para catalogos de vehiculos (DEBEN IR ANTES DE LAS RUTAS CON {id})
Route::post('/vehiculos/marcas', [App\Http\Controllers\VehiculoController::class, 'storeMarca'])->name('vehiculos.marcas.store')->middleware('auth');
Route::delete('/vehiculos/marcas/{id}', [App\Http\Controllers\VehiculoController::class, 'destroyMarca'])->name('vehiculos.marcas.destroy')->middleware('auth');
Route::post('/vehiculos/tipos', [App\Http\Controllers\VehiculoController::class, 'storeTipoVehiculo'])->name('vehiculos.tipos.store')->middleware('auth');
Route::delete('/vehiculos/tipos/{id}', [App\Http\Controllers\VehiculoController::class, 'destroyTipoVehiculo'])->name('vehiculos.tipos.destroy')->middleware('auth');

Route::get('/vehiculos/{id}/edit', [App\Http\Controllers\VehiculoController::class, 'edit'])->name('vehiculos.edit')->middleware('auth');
Route::post('/vehiculos/{id}', [App\Http\Controllers\VehiculoController::class, 'update'])->name('vehiculos.update')->middleware('auth');
Route::delete('/vehiculos/{id}', [App\Http\Controllers\VehiculoController::class, 'destroy'])->name('vehiculos.destroy')->middleware('auth');

// Lógica integrada de Alquileres de Vehículos
Route::get('/vehiculos/{id}/alquileres', [App\Http\Controllers\VehiculoController::class, 'alquileres'])->name('vehiculos.alquileres')->middleware('auth');
Route::post('/vehiculos/{id}/alquileres', [App\Http\Controllers\VehiculoController::class, 'registrarAlquiler'])->name('vehiculos.alquileres.store')->middleware('auth');
Route::post('/vehiculos/alquileres/{id}', [App\Http\Controllers\VehiculoController::class, 'actualizarAlquiler'])->name('vehiculos.alquileres.update')->middleware('auth');
Route::delete('/alquileres/{id}', [App\Http\Controllers\VehiculoController::class, 'eliminarAlquiler'])->name('vehiculos.alquileres.destroy')->middleware('auth');





Route::prefix('alquiler_vehiculo')->group(function () {
    Route::get('/', [App\Http\Controllers\Alquiler_VehiculoController::class, 'index'])->name('alquiler_vehiculo.index');
    Route::get('/create', [App\Http\Controllers\Alquiler_VehiculoController::class, 'create'])->name('alquiler_vehiculo.create');
    Route::get('/details', [App\Http\Controllers\Alquiler_VehiculoController::class, 'details'])->name('alquiler_vehiculo.details');
    Route::post('/', [App\Http\Controllers\Alquiler_VehiculoController::class, 'guardar'])->name('alquiler_vehiculo.store');
    Route::get('/{id}/edit', [App\Http\Controllers\Alquiler_VehiculoController::class, 'edit'])->name('alquiler_vehiculo.edit');
    Route::post('/{id}', [App\Http\Controllers\Alquiler_VehiculoController::class, 'update'])->name('alquiler_vehiculo.update');
    Route::post('/{id}/entregar', [App\Http\Controllers\Alquiler_VehiculoController::class, 'entregar'])->name('alquiler_vehiculo.entregar');

    //  RUTAS NUEVAS PARA EL BUSCADOR SELECT2 (AJAX)
    Route::get('/buscar-clientes', [App\Http\Controllers\Alquiler_VehiculoController::class, 'buscarClientes'])->name('alquiler_vehiculo.buscarClientes');
    Route::get('/buscar-vehiculos', [App\Http\Controllers\Alquiler_VehiculoController::class, 'buscarVehiculos'])->name('alquiler_vehiculo.buscarVehiculos');

    Route::delete('/{id}', [App\Http\Controllers\Alquiler_VehiculoController::class, 'destroy'])->name('alquiler_vehiculo.destroy');
})->middleware('auth');

/* NUEVOS MÓDULOS DE TRANSACCIONES */
Route::middleware('auth')->group(function () {
    // Clientes
    Route::get('/clientes', [App\Http\Controllers\ClienteController::class, 'index'])->name('clientes.index');
    Route::get('/clientes/create', [App\Http\Controllers\ClienteController::class, 'create'])->name('clientes.create');
    Route::post('/clientes', [App\Http\Controllers\ClienteController::class, 'store'])->name('clientes.store');
    Route::get('/clientes/{id}/edit', [App\Http\Controllers\ClienteController::class, 'edit'])->name('clientes.edit');
    Route::post('/clientes/{id}', [App\Http\Controllers\ClienteController::class, 'update'])->name('clientes.update');
    Route::delete('/clientes/{id}', [App\Http\Controllers\ClienteController::class, 'destroy'])->name('clientes.destroy');

    // Productos
    Route::get('/productos', [App\Http\Controllers\ProductoController::class, 'index'])->name('productos.index');
    Route::get('/productos/reporte-pdf', [App\Http\Controllers\ProductoController::class, 'reportePDF'])->name('productos.reportePDF');
    Route::get('/productos/{id}/reporte-pdf', [App\Http\Controllers\ProductoController::class, 'reporteIndividualPDF'])->name('productos.reporteIndividualPDF');
    Route::get('/productos/reporte-excel', [App\Http\Controllers\ProductoController::class, 'reporteExcel'])->name('productos.reporteExcel');
    Route::get('/productos/create', [App\Http\Controllers\ProductoController::class, 'create'])->name('productos.create');
    Route::post('/productos', [App\Http\Controllers\ProductoController::class, 'store'])->name('productos.store');
    Route::get('/productos/{id}/edit', [App\Http\Controllers\ProductoController::class, 'edit'])->name('productos.edit');
    Route::post('/productos/{id}', [App\Http\Controllers\ProductoController::class, 'update'])->name('productos.update');
    Route::delete('/productos/{id}', [App\Http\Controllers\ProductoController::class, 'destroy'])->name('productos.destroy');

    // Inventario
    Route::get('/inventario', [App\Http\Controllers\InventarioController::class, 'index'])->name('inventario.index');
    Route::get('/inventario/reporte-pdf', [App\Http\Controllers\InventarioController::class, 'reportePDF'])->name('inventario.reportePDF');
    Route::get('/inventario/reporte-excel', [App\Http\Controllers\InventarioController::class, 'reporteExcel'])->name('inventario.reporteExcel');
    Route::post('/inventario/ajustar', [App\Http\Controllers\InventarioController::class, 'ajustar'])->name('inventario.ajustar');
    Route::get('/inventario/{id}/historial', [App\Http\Controllers\InventarioController::class, 'historial'])->name('inventario.historial');

    // Tesorería
    Route::get('/tesoreria', [App\Http\Controllers\TesoreriaController::class, 'index'])->name('tesoreria.index');
    Route::get('/tesoreria/reporte-pdf', [App\Http\Controllers\TesoreriaController::class, 'reportePDF'])->name('tesoreria.reportePDF');
    Route::get('/tesoreria/reporte-excel', [App\Http\Controllers\TesoreriaController::class, 'reporteExcel'])->name('tesoreria.reporteExcel');
    Route::get('/tesoreria/reporte-historial-pdf', [App\Http\Controllers\TesoreriaController::class, 'reporteHistorialPDF'])->name('tesoreria.reporteHistorialPDF');
    Route::get('/tesoreria/historial', [App\Http\Controllers\TesoreriaController::class, 'historialTransacciones'])->name('tesoreria.historial');
    Route::get('/tesoreria/transaccion/{id}', [App\Http\Controllers\TesoreriaController::class, 'detalleTransaccion'])->name('tesoreria.detalleTransaccion');
    Route::post('/tesoreria', [App\Http\Controllers\TesoreriaController::class, 'store'])->name('tesoreria.store');

    // Facturas
    Route::get('/facturas', [App\Http\Controllers\FacturaController::class, 'index'])->name('facturas.index');
    Route::get('/facturas/reporte-pdf', [App\Http\Controllers\FacturaController::class, 'reportePDF'])->name('facturas.reportePDF');
    Route::get('/facturas/reporte-excel', [App\Http\Controllers\FacturaController::class, 'reporteExcel'])->name('facturas.reporteExcel');
    Route::get('/facturas/{id}/reporte-pdf', [App\Http\Controllers\FacturaController::class, 'reporteFacturaPDF'])->name('facturas.reporteFacturaPDF');
    Route::get('/facturas/{id}/edit', [App\Http\Controllers\FacturaController::class, 'edit'])->name('facturas.edit');
    Route::get('/facturas/buscar-clientes', [App\Http\Controllers\FacturaController::class, 'buscarClientes'])->name('facturas.buscarClientes');
    Route::get('/facturas/buscar-productos', [App\Http\Controllers\FacturaController::class, 'buscarProductos'])->name('facturas.buscarProductos');
    Route::get('/facturas/create', [App\Http\Controllers\FacturaController::class, 'create'])->name('facturas.create');
    Route::post('/facturas', [App\Http\Controllers\FacturaController::class, 'store'])->name('facturas.store');
    Route::post('/facturas/{id}', [App\Http\Controllers\FacturaController::class, 'update'])->name('facturas.update');
    Route::get('/facturas/{id}', [App\Http\Controllers\FacturaController::class, 'show'])->name('facturas.show');
    Route::delete('/facturas/{id}', [App\Http\Controllers\FacturaController::class, 'destroy'])->name('facturas.destroy');
});

