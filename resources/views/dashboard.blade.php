<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:gap-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-start gap-3 sm:gap-4">
                    <div class="p-2 sm:p-3 bg-indigo-50 dark:bg-gray-800 rounded-lg sm:rounded-xl shadow-sm flex-shrink-0">
                        <svg class="w-6 sm:w-8 h-6 sm:h-8 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z" />
                        </svg>
                    </div>

                    <div class="flex-1 min-w-0">
                        <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900 dark:text-white line-clamp-2">HARPIX <span class="text-indigo-500">Biblioteca Musical</span></h1>
                        <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1">Panel profesional · Gestiona partituras y catálogos con precisión</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-4 w-full sm:w-auto">
                    <div class="text-right flex-1 sm:flex-none">
                        <p class="text-xs sm:text-sm text-gray-500">Bienvenido,</p>
                        <p class="font-semibold text-sm sm:text-base text-gray-900 dark:text-white line-clamp-1">{{ Auth::user()->name }}</p>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <main>
        <section class="relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('https://images.pexels.com/photos/164821/pexels-photo-164821.jpeg?auto=compress&cs=tinysrgb&w=1600')] bg-cover bg-center opacity-70"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-black/10 to-black/70"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white">Tu biblioteca de partituras, siempre lista</h2>
                <p class="mt-3 max-w-2xl text-base sm:text-lg text-white/80">Explora, organiza y añade partituras con un flujo optimizado que se adapta a tu ritmo.</p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative">
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl ring-1 ring-black/5 dark:ring-white/10 p-6 sm:p-8">
                <h2 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-white mb-4">Biblioteca</h2>
                <livewire:partituras.index />
            </div>
        </section>
    </main>
</x-app-layout>
                                                                                      