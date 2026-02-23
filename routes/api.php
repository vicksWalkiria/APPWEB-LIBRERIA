<?php

use App\Http\Controllers\PartituraController;
use Illuminate\Support\Facades\Route;

Route::apiResource('partituras', PartituraController::class);
