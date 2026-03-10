<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use function Livewire\Volt\{state};

$logout = function (Logout $logout) {
    $logout();

    $this->redirect('/', navigate: false);
};

?>

<nav class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Logo + Links -->
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('partituras.index') }}" wire:navigate>
                        <x-application-logo class="block h-8 sm:h-9 w-auto fill-current text-indigo-600" />
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Inicio
                    </x-nav-link>

                    @if (auth()->user()?->is_admin)
                        <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                            Usuarios
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Right side -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">

                @auth
                    <livewire:notificaciones-bell />
                @endauth

                <!-- Dark mode toggle -->
                <button type="button" data-theme-toggle
                    class="p-2 rounded-full text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none transition"
                    aria-label="Cambiar tema">
                    <svg class="theme-icon-light h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>

                    <svg class="theme-icon-dark h-5 w-5 text-yellow-500 hidden" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                    </svg>
                </button>

                <!-- User dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            <div x-data="{{ json_encode(['name' => auth()->user()->name ?? 'Menú']) }}" x-text="name"
                                x-on:profile-updated.window="name = $event.detail.name"></div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @if (auth()->check())
                            <x-dropdown-link :href="route('profile')" wire:navigate>
                                Perfil
                            </x-dropdown-link>

                            <button wire:click="logout" class="w-full text-start">
                                <x-dropdown-link>Cerrar sesión</x-dropdown-link>
                            </button>
                        @else
                            <x-dropdown-link :href="route('login')" wire:navigate>
                                Iniciar sesión
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('register')" wire:navigate>
                                Registrarse
                            </x-dropdown-link>
                        @endif
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile menu button -->
            <div class="-me-2 flex items-center sm:hidden">
                <button id="mobile-menu-button" type="button"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none transition duration-150 ease-in-out"
                    aria-controls="mobile-menu" aria-expanded="false">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path class="menu-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path class="menu-close hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Menú móvil --}}
    <div id="mobile-menu" class="hidden sm:hidden fixed inset-0 z-40">
        <div id="mobile-menu-overlay" class="hidden absolute inset-0 bg-black/30 backdrop-blur-sm"></div>

        <div id="mobile-menu-panel"
            class="relative flex h-full w-full max-w-xs flex-col bg-white dark:bg-gray-900 shadow-xl transform -translate-x-full transition-transform duration-200 ease-out">
            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200 dark:border-gray-700">
                <a href="{{ route('partituras.index') }}" wire:navigate class="flex items-center gap-2">
                    <x-application-logo class="h-8 w-8 text-indigo-600 dark:text-indigo-400" />
                    <span class="text-lg font-semibold text-gray-900 dark:text-gray-100">HARPIX</span>
                </a>

                <button id="mobile-menu-close" type="button"
                    class="p-2 rounded-md text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    aria-label="Cerrar menú">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-4 py-5 space-y-2">
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                    Inicio
                </x-responsive-nav-link>

                @if (auth()->user()?->is_admin)
                    <x-responsive-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')" wire:navigate>
                        Usuarios
                    </x-responsive-nav-link>
                @endif

                <button type="button" data-theme-toggle
                    class="w-full text-left flex items-center justify-between px-4 py-2 rounded-lg text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                    <span class="theme-label">Modo oscuro</span>
                    <span class="text-sm opacity-75 theme-emoji">🌙</span>
                </button>
            </div>

            <div class="px-4 py-4 border-t border-gray-200 dark:border-gray-700">
                @if (auth()->check())
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ auth()->user()->name }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Mi cuenta</p>
                        </div>
                        <span
                            class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-200">Activa</span>
                    </div>

                    <div class="mt-4 space-y-2">
                        <x-responsive-nav-link :href="route('profile')" wire:navigate>
                            Perfil
                        </x-responsive-nav-link>

                        <button wire:click="logout" class="w-full text-left">
                            <x-responsive-nav-link>Cerrar sesión</x-responsive-nav-link>
                        </button>
                    </div>
                @else
                    <div class="space-y-2">
                        <x-responsive-nav-link :href="route('login')" wire:navigate>
                            Iniciar sesión
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('register')" wire:navigate>
                            Registrarse
                        </x-responsive-nav-link>
                    </div>
                @endif
            </div>
        </div>
    </div>
</nav>

<script>
    (function() {
        const themeKey = 'theme';
        const html = document.documentElement;

        const getStoredTheme = () => localStorage.getItem(themeKey);
        const getPreferredTheme = () => window.matchMedia?.('(prefers-color-scheme: dark)').matches ? 'dark' :
            'light';
        const setTheme = (mode) => {
            const isDark = mode === 'dark';
            html.classList.toggle('dark', isDark);
            localStorage.setItem(themeKey, isDark ? 'dark' : 'light');
            updateThemeControls(isDark);
        };

        const updateThemeControls = (isDark) => {
            document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
                const iconLight = button.querySelector('.theme-icon-light');
                const iconDark = button.querySelector('.theme-icon-dark');
                if (iconLight) iconLight.classList.toggle('hidden', isDark);
                if (iconDark) iconDark.classList.toggle('hidden', !isDark);
            });

            document.querySelectorAll('.theme-label').forEach((label) => {
                label.textContent = isDark ? 'Modo claro' : 'Modo oscuro';
            });

            document.querySelectorAll('.theme-emoji').forEach((emoji) => {
                emoji.textContent = isDark ? '🌞' : '🌙';
            });
        };

        const initTheme = () => {
            const stored = getStoredTheme();
            setTheme(stored || getPreferredTheme());

            window.addEventListener('storage', (event) => {
                if (event.key === themeKey) {
                    setTheme(event.newValue === 'dark' ? 'dark' : 'light');
                }
            });
        };

        const toggleTheme = () => {
            const isDark = html.classList.contains('dark');
            setTheme(isDark ? 'light' : 'dark');
        };

        const openMobileMenu = () => {
            const menu = document.getElementById('mobile-menu');
            const panel = document.getElementById('mobile-menu-panel');
            const overlay = document.getElementById('mobile-menu-overlay');
            const button = document.getElementById('mobile-menu-button');
            if (!menu || !panel || !overlay || !button) return;

            menu.classList.remove('hidden');
            overlay.classList.remove('hidden');
            panel.classList.remove('-translate-x-full');
            panel.classList.add('translate-x-0');
            button.setAttribute('aria-expanded', 'true');
            button.querySelector('.menu-open')?.classList.add('hidden');
            button.querySelector('.menu-close')?.classList.remove('hidden');
        };

        const closeMobileMenu = () => {
            const menu = document.getElementById('mobile-menu');
            const panel = document.getElementById('mobile-menu-panel');
            const overlay = document.getElementById('mobile-menu-overlay');
            const button = document.getElementById('mobile-menu-button');
            if (!menu || !panel || !overlay || !button) return;

            panel.classList.add('-translate-x-full');
            panel.classList.remove('translate-x-0');
            overlay.classList.add('hidden');
            menu.classList.add('hidden');
            button.setAttribute('aria-expanded', 'false');
            button.querySelector('.menu-open')?.classList.remove('hidden');
            button.querySelector('.menu-close')?.classList.add('hidden');
        };

        document.addEventListener('DOMContentLoaded', () => {
            initTheme();

            document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
                btn.addEventListener('click', (event) => {
                    event.preventDefault();
                    toggleTheme();
                });
            });

            const openBtn = document.getElementById('mobile-menu-button');
            const closeBtn = document.getElementById('mobile-menu-close');
            const overlay = document.getElementById('mobile-menu-overlay');

            if (openBtn) {
                openBtn.addEventListener('click', (event) => {
                    event.preventDefault();
                    const expanded = openBtn.getAttribute('aria-expanded') === 'true';
                    (expanded ? closeMobileMenu : openMobileMenu)();
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', (event) => {
                    event.preventDefault();
                    closeMobileMenu();
                });
            }

            if (overlay) {
                overlay.addEventListener('click', () => closeMobileMenu());
            }

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeMobileMenu();
                }
            });
        });
    })();
</script>
