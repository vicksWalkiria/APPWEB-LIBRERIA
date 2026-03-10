<div
    x-data="{ open: @entangle($attributes->wire('model')) }"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modal-title"
    @keydown.escape.window="open = false"
>

    <div
        x-show="open"
        x-transition
        @click.outside="open = false"
        class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6"
    >
        <h2 id="modal-title" class="text-lg font-semibold text-gray-800">
            {{ $title }}
        </h2>

        <p class="mt-3 text-gray-600">
            {{ $slot }}
        </p>

        <div class="mt-6 flex justify-end space-x-3">
            <button
                type="button"
                @click="open = false"
                class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 transition focus:outline-none focus:ring-2 focus:ring-gray-400"
            >
                Cancelar
            </button>

            <button
                type="button"
                wire:click="{{ $confirmAction }}"
                class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition focus:outline-none focus:ring-2 focus:ring-red-500"
            >
                Aceptar
            </button>
        </div>
    </div>
</div>
