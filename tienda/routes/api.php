<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;

Route::get('/productos', [ProductoController::class, 'index']);
Route::get('/ventas',    [VentaController::class, 'index']);
Route::post('/ventas',   [VentaController::class, 'store']);
