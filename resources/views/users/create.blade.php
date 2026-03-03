@extends('layouts.app')

@section('title', 'Nuevo Usuario')

@section('content')

<main class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <header class="mb-8 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Crear nuevo usuario</h1>
            <p class="text-gray-500 text-sm mt-1">Rellena los datos y pulsa guardar. (Front-end)</p>
        </div>
    </header>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="card max-w-md mx-auto">
        @include('users.partials.form', ['action' => '#', 'method' => 'POST'])
    </div>

</main>

@endsection