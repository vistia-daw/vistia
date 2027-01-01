<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AprobacionMarcaController;


Route::get('/', function () {
    return view('welcome');
});

// Mostrar el listado de marcas pendientes de aprobación al administrador
Route::get('/admin/solicitudes-marcas', [AprobacionMarcaController::class, 'index'])
    ->name('admin.solicitudes-marcas');

// Aprobar o rechazar una marca mediante su identificador
Route::post('/admin/solicitudes-marcas/{id}', [AprobacionMarcaController::class, 'resolver'])
    ->whereNumber('id')
    ->name('admin.solicitudes-marcas.resolver');