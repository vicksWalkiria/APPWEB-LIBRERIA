<?php

use App\Http\Controllers\PartituraController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Rutas PÚBLICAS
Route::post('/login', [AuthController::class, 'login']); //

// Rutas PROTEGIDAS
Route::middleware('auth:sanctum')->group(function () {

    // Ruta para obtener datos del usuario
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Ruta de Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Rutas de partituras
    Route::apiResource('partituras', PartituraController::class);
});
