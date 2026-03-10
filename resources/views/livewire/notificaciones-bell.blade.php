<div class="relative ml-3" x-data="{ open: false }">
    <button @click="open = !open" class="relative p-2 text-gray-400 hover:text-gray-500 focus:outline-none transition">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>

        @if ($notificaciones->count() > 0)
            <span
                class="absolute top-0 right-0 block h-5 w-5 transform translate-x-1/2 -translate-y-1/2 text-center text-[10px] leading-5 font-bold text-white bg-red-500 rounded-full">
                {{ $notificaciones->count() }}
            </span>
        @endif
    </button>

    <div x-show="open" @click.away="open = false"
        class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md shadow-lg z-50"
        style="display: none;">
        <div
            class="px-4 py-2 bg-gray-50 dark:bg-gray-700 border-b dark:border-gray-600 font-bold text-sm text-gray-700 dark:text-gray-200">
            Notificaciones
        </div>
        <div class="max-h-60 overflow-y-auto">
            @forelse($notificaciones as $n)
                <div class="flex items-center px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                    <div class="flex-1 text-sm">
                        <a href="{{ $n->data['url'] ?? route('partituras.index') }}"
                            wire:click="marcarComoLeida('{{ $n->id }}')" class="block hover:underline">
                            <p class="font-semibold text-gray-900 dark:text-white">{{ $n->data['titulo'] }}</p>
                            <p class="text-gray-500 dark:text-gray-300">{{ $n->data['mensaje'] }}</p>
                        </a>
                    </div>
                    <button wire:click="marcarComoLeida('{{ $n->id }}')" class="ml-2 text-blue-500">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" />
                        </svg>
                    </button>
                </div>
            @empty
                <div class="px-4 py-6 text-center text-gray-500 text-sm">No hay avisos nuevos</div>
            @endforelse
        </div>
    </div>
</div>
