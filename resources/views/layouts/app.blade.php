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
        <div class="max-w-7xl mx-auto px-6 py-6 sm:flex sm:justify-between sm:items-center text-sm text-gray-600">
            <div class="text-center sm:text-left">
                © {{ date('Y') }} Librería Musical
            </div>
            <nav class="mt-2 sm:mt-0 flex justify-center gap-4">
                <a href="{{ url('/') }}" class="hover:underline">Inicio</a>
                <a href="{{ route('partituras.index') }}" class="hover:underline">Partituras</a>
                @if(auth()->user()?->is_admin)
                    <a href="{{ route('admin.users') }}" class="hover:underline">Usuarios</a>
                @endif
            </nav>
        </div>
    </footer>

    @livewireScripts

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        (function(){
            const btn = document.getElementById('dark-mode-toggle');
            const btnMobile = document.getElementById('dark-mode-toggle-mobile');
            const iconSun = document.getElementById('icon-sun');
            const iconMoon = document.getElementById('icon-moon');
            const iconSunM = document.getElementById('icon-sun-mobile');
            const iconMoonM = document.getElementById('icon-moon-mobile');
            const darkClass = 'dark';
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const saved = localStorage.getItem('theme');
            const root = document.documentElement;
            const isDark = saved ? saved === 'dark' : prefersDark;

            function updateIcons(dark){
                [iconSun, iconSunM].forEach(i=>{ if(i) i.classList.toggle('hidden', !dark); });
                [iconMoon, iconMoonM].forEach(i=>{ if(i) i.classList.toggle('hidden', dark); });
                if(btn) btn.setAttribute('aria-pressed', dark);
                if(btnMobile) btnMobile.setAttribute('aria-pressed', dark);
            }

            function apply(dark){
                if(dark) root.classList.add(darkClass); else root.classList.remove(darkClass);
                updateIcons(dark);
            }

            apply(isDark);

            function toggleHandler(){
                const dark = root.classList.toggle(darkClass);
                localStorage.setItem('theme', dark ? 'dark' : 'light');
                updateIcons(dark);
            }

            if(btn) btn.addEventListener('click', toggleHandler);
            if(btnMobile) btnMobile.addEventListener('click', toggleHandler);
        })();
    </script>

    <script>
        document.addEventListener('livewire:navigated', () => {
            window.scrollTo(0, 0);
            document.body.style.overflow = 'auto';
        });
    </script>
</body>
</html>
