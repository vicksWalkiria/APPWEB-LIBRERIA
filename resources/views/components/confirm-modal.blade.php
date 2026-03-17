<div
    x-data="{ open: @entangle($attributes->wire('model')) }"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm px-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modal-title"
    @keydown.escape.window="open = false"
>
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.outside="open = false"
        class="bg-white dark:bg-gray-800 w-full max-w-md rounded-2xl shadow-xl p-6 border border-transparent dark:border-gray-700 transition-colors"
    >
        <h2 id="modal-title" class="text-lg font-semibold text-gray-800 dark:text-white">
            {{ $title }}
        </h2>

        <div class="mt-3 text-gray-600 dark:text-gray-300">
            {{ $slot }}
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <button
                type="button"
                @click="open = false"
                class="px-4 py-2 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-300 dark:hover:bg-gray-600 transition-all focus:outline-none focus:ring-2 focus:ring-gray-400"
            >
                Cancelar
            </button>

            <button
                type="button"
                wire:click="{{ $confirmAction }}"
                class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 active:bg-red-800 transition-all focus:outline-none focus:ring-2 focus:ring-red-500 shadow-sm shadow-red-200 dark:shadow-none"
            >
                Aceptar
            </button>
        </div>
    </div>
</div>
