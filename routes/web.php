<?php

use App\Livewire\Partituras\Index;
use Illuminate\Support\Facades\Route;
use App\Livewire\Partituras\CreatePartitura;
use App\Livewire\Partituras\EditPartitura;
use Illuminate\Support\Facades\Auth;

Route::get('/', Index::class)->name('partituras.index');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::post('logout', function () {
    Auth::guard('web')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->middleware('auth')->name('logout');

    //crear partitura
Route::get('partituras/create', CreatePartitura::class)
    ->middleware(['auth'])
    ->name('partituras.create');

    //editar partitura
Route::get('partituras/{partitura}/edit', EditPartitura::class)
    ->middleware(['auth'])
    ->name('partituras.edit');

// front-end dummy routes para gestión de usuarios (vistas solamente)
Route::view('users', 'users.index')
    ->middleware(['auth'])
    ->name('users.index');

Route::get('users/create', function () {
    return view('users.create');
})->middleware(['auth'])->name('users.create');

Route::get('users/{user}/edit', function (\App\Models\User $user) {
    return view('users.edit', compact('user'));
})->middleware(['auth'])->name('users.edit');

require __DIR__.'/auth.php';
