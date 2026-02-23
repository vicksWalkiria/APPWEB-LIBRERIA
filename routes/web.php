<?php

use App\Livewire\Partituras\Index;
use Illuminate\Support\Facades\Route;


Route::get('/', Index::class)->name('partituras.index');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
