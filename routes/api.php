<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController; 
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\CategoriaController;

// 1. Rutas Públicas
Route::post('/login', [AuthController::class, 'login']);
Route::apiResource('productos', ProductoController::class);
Route::apiResource('categorias', CategoriaController::class);
Route::get('categorias/{categoria}/productos', [CategoriaController::class, 'productos']);

// --- MUEVE ESTA LÍNEA AQUÍ AFUERA ---
Route::post('/pedidos', [PedidoController::class, 'store']); 

// 2. Rutas Privadas (Requieren Token de Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    // Route::post('/pedidos', [PedidoController::class, 'store']); // Ya no va aquí
});