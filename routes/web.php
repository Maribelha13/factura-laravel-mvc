<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FacturaController;

// Esta es la ruta de la página de bienvenida, ya la tenías
Route::get('/', function () {
    return view('welcome');
});

// Ruta para mostrar el formulario
Route::get('/factura', [FacturaController::class, 'index']);

// Ruta para procesar el formulario
Route::post('/factura', [FacturaController::class, 'calcular']);