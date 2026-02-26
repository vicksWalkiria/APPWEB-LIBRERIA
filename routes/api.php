<?php

use App\Http\Controllers\PartituraController;
use Illuminate\Support\Facades\Route;

Route::apiResource('partituras', PartituraController::class);
//TODO añadir autenticación y autorización a las rutas de la API
