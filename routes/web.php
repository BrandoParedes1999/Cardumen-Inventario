<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Rutas de ejemplo para los CRUDs (luego las completaremos)
    Route::resource('empresas', EmpresaController::class);
    Route::resource('empleados', EmpleadoController::class);
    Route::resource('categorias', CategoriaController::class);
    Route::resource('articulos', ArticuloController::class);
    Route::resource('asignaciones', AsignacionController::class);
    Route::resource('mantenimientos', MantenimientoController::class);
    
    Route::view('/reportes', 'reportes.index')->name('reportes.index');
});

require __DIR__.'/auth.php';
