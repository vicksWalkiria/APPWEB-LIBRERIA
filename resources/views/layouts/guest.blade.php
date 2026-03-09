<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Lifehouse Biblioteca Musical') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script>
            // Keep theme consistent with main app (no reload needed)
            window.theme = window.theme || {
                key: 'theme',
                get() {
                    return localStorage.getItem(this.key);
                },
                set(value) {
                    localStorage.setItem(this.key, value);
                    document.documentElement.classList.toggle('dark', value === 'dark');
                },
                init() {
                    const stored = this.get();
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    const value = stored === 'dark' || (!stored && prefersDark) ? 'dark' : 'light';
                    this.set(value);
                },
            };

            window.theme.init();

            window.addEventListener('storage', (event) => {
                if (event.key === window.theme.key) {
                    window.theme.init();
                }
            });
        </script>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-100 dark:bg-gray-900">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-4 sm:pt-6 px-4 sm:px-0 bg-gray-100 dark:bg-gray-900">
            <div>
                <a href="/" wire:navigate>
                    <x-application-logo class="w-16 sm:w-20 h-16 sm:h-20 fill-current text-gray-500" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-4 sm:mt-6 px-4 sm:px-6 py-4 sm:py-6 bg-white dark:bg-gray-800 shadow-md overflow-hidden rounded-lg sm:rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
