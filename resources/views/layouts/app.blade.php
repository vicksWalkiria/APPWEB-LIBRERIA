<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script>
            (function() {
                const root = document.documentElement;
                const savedTheme = localStorage.getItem('theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                    root.classList.add('dark');
                } else {
                    root.classList.remove('dark');
                }
            })();
        </script>
    </head>
    <body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">
        <div class="min-h-screen">
            <livewire:layout.navigation />

            @if (isset($header))
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main>
                {{ $slot }}
            </main>
        </div>

        <script>
            // Theme utils: keep theme in sync across pages / Livewire navigation (no reload needed)
            window.theme = {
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

            document.addEventListener('livewire:navigating', () => {
                // Limpieza antes de salir de la página
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open', 'overflow-hidden');
                document.body.style.overflow = 'auto';
            });

            document.addEventListener('livewire:navigated', () => {
                // Acción al llegar a la nueva página
                window.scrollTo(0, 0);
                document.body.style.overflow = 'auto';
                document.body.classList.remove('modal-open', 'overflow-hidden');

                window.theme.init();

                if (window.Livewire) {
                    window.Livewire.navigating = false;
                }
            });
        </script>
    </body>
</html>
