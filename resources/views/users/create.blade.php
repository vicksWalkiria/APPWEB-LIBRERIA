@extends('layouts.app')

@section('content')

<main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Crear Usuario</h1>
        <p class="text-gray-500 text-sm mt-2">Formulario para registrar un nuevo usuario.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        @include('users.partials._form')
    </div>

</main>

@endsection