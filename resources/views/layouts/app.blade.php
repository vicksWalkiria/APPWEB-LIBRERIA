<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Librería digital de partituras musicales">
    <title>@yield('title', 'Librería Musical')</title>

    <link rel="icon" href="/favicon.ico" type="image/x-icon">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-screen bg-gradient-to-br from-gray-50 via-indigo-50 to-purple-50 font-sans antialiased text-gray-800">

    <header class="bg-white shadow-sm">
        @include('livewire.layout.navigation')
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <footer class="bg-white border-t mt-10">
        <div class="max-w-7xl mx-auto px-6 py-6 text-center text-gray-600 text-sm">
            © {{ date('Y') }} Librería Musical
        </div>
    </footer>

    @livewireScripts

    <!-- Alpine JS -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
