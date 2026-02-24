<?php

use App\Livewire\Partituras\Index;
use Illuminate\Support\Facades\Route;
use App\Livewire\Partituras\CreatePartitura;


Route::get('/', Index::class)->name('partituras.index');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

    //crear partitura
Route::get('partituras/create', CreatePartitura::class)
    ->middleware(['auth'])
    ->name('partituras.create');

require __DIR__.'/auth.php';
