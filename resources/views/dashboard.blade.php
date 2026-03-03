<?php
use App\Models\Partitura;
use App\Models\TipoPartitura;
use Livewire\Volt\Component;

// new class extends Component {
//     public function render():mixed {
//         return view('livewire.dashboard', [
//             'totalPartituras' => Partitura::count(),
//             'totalTipos' => TipoPartitura::count(),
//             'ultimaActualizacion' => Partitura::latest()->first()?->created_at->diffForHumans() ?? 'N/A',
//         ]);
//     }
// };
?>

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:gap-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-start gap-3 sm:gap-4">
                    <div class="p-2 sm:p-3 bg-indigo-50 dark:bg-gray-800 rounded-lg sm:rounded-xl shadow-sm flex-shrink-0">
                        <svg class="w-6 sm:w-8 h-6 sm:h-8 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                        </svg>
                    </div>

                    <div class="flex-1 min-w-0">
                        <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900 dark:text-white line-clamp-2">Lifehouse <span class="text-indigo-500">Biblioteca Musical</span></h1>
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

    <div class="py-4 sm:py-6 min-h-[calc(100vh-160px)] bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-4 sm:mb-6">
                <div class="bg-white dark:bg-gray-800 p-4 sm:p-6 rounded-lg sm:rounded-2xl shadow">
                    <p class="text-xs sm:text-sm text-gray-500">Partituras totales</p>
                    <p class="mt-2 text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">-</p>
                </div>

                <div class="bg-white dark:bg-gray-800 p-4 sm:p-6 rounded-lg sm:rounded-2xl shadow">
                    <p class="text-xs sm:text-sm text-gray-500">Tipos de partitura</p>
                    <p class="mt-2 text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">-</p>
                </div>

                <div class="bg-white dark:bg-gray-800 p-4 sm:p-6 rounded-lg sm:rounded-2xl shadow">
                    <p class="text-xs sm:text-sm text-gray-500">Últimas añadidas</p>
                    <p class="mt-2 text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">-</p>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg sm:rounded-2xl shadow p-4 sm:p-6">
                <h2 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-white mb-4">Biblioteca</h2>
                <livewire:partituras.index />
            </div>
        </div>
    </div>
</x-app-layout>
