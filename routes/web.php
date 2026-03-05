<?php

use App\Livewire\Partituras\Index;
use Illuminate\Support\Facades\Route;
use App\Livewire\Partituras\CreatePartitura;
use App\Livewire\Partituras\EditPartitura;
use App\Livewire\Admin\UserManagement;
use Illuminate\Support\Facades\Auth;

Route::get('/', Index::class)->name('partituras.index');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

    //ruta para contadores
//     Route::get('dashboard', function () {
//     $totalPartituras = Partitura::count();
//     $totalTipos = Partitura::distinct('tipo')->count('tipo');
//     $ultimaActualizacion = Partitura::latest('updated_at')->value('updated_at');
//     return view('dashboard', compact('totalPartituras', 'totalTipos', 'ultimaActualizacion'));
// })->middleware(['auth', 'verified'])
//     ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');
// Rutas para administración de usuarios
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/usuarios', UserManagement::class)->name('admin.users');
});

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

require __DIR__.'/auth.php';
