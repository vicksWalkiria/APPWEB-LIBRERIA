@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')

<main class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <header class="mb-8 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1-1v2m0 12v2m0-1h2m-2 0H9m12-8a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Editar usuario</h1>
            <p class="text-gray-500 text-sm mt-1">Ajusta los campos que necesites y pulsa guardar.</p>
        </div>
    </header>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="card max-w-md mx-auto">
        @include('users.partials.form', ['action' => '#', 'method' => 'PUT', 'user' => $user])
    </div>

</main>

@endsection