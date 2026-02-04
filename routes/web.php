<?php

// Para recibir datos del cliente
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SumaController;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/inicio', function () {
    return view('inicio');
});

/*
Route::get('/suma', function () {
    return view('suma');
});
*/

// Esta ruta responde a una petición GET a /suma
// delega la lógica al controlador SumaController
// y ejecuta el método index()
Route::get('/suma', [SumaController::class, 'index']);
Route::post('/suma', [SumaController::class, 'suma']);
Route::get('/productos', [ProductoController::class, 'index']);


/// Un ejemplo de middleware
// Route::get('/productos', [ProductoController::class, 'index'])->middleware('age');

