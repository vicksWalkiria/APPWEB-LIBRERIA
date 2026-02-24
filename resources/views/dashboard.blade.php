<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-indigo-500/10 rounded-lg">
                    <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                    </svg>
                </div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-white leading-tight tracking-tight">
                    {{ __('Mi Biblioteca') }} <span class="text-indigo-500">Musical</span>
                </h2>
            </div>
            
            <div class="hidden sm:block">
                <p class="text-xs text-gray-500 uppercase tracking-widest font-semibold">
                    {{ Auth::user()->name }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6 min-h-[calc(100vh-160px)] bg-gray-50/50 dark:bg-gray-900/50">
        <livewire:partituras.index />
    </div>
</x-app-layout>