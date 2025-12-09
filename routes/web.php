<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductoController;

Route::get('/productos', [ProductoController::class, 'index']);
Route::post('/productos', [ProductoController::class, 'store']);
Route::get('/productos/stock-alto', [ProductoController::class, 'stockAlto']);


Route::get('/', function () {
    return view('welcome');
});
