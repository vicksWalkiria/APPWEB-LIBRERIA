<div id="contenedor-raiz-livewire" class="py-4 sm:py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div id="mi-biblioteca-contenido"
            class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg sm:rounded-xl">
            <div class="p-4 sm:p-6 text-gray-900 dark:text-gray-100">

                <div class="flex flex-col gap-4 sm:gap-6 mb-6 sm:mb-8">
                    <div>
                        <h2 class="text-xl sm:text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white">
                            Biblioteca de <span class="text-indigo-500">Partituras</span>
                        </h2>
                        <div class="mt-3 sm:mt-4">
                            {{-- Botón que abre el modal --}}
                            <x-primary-button x-data=""
                                x-on:click.prevent="$dispatch('open-modal', 'create-partitura-modal')"
                                class="bg-indigo-600 hover:bg-indigo-700 rounded-lg sm:rounded-xl shadow-lg text-sm sm:text-base py-2 sm:py-2.5 px-3 sm:px-4">
                                Nueva Partitura
                            </x-primary-button>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 items-stretch sm:items-center">
                        <div class="relative flex-1 sm:flex-none sm:w-48">
                            <select wire:model.live="filtroTipo"
                                class="block w-full pl-3 pr-10 py-2 sm:py-2.5 border border-gray-300 dark:border-gray-700 rounded-lg sm:rounded-xl bg-gray-50 dark:bg-gray-900 text-gray-500 focus:ring-2 focus:ring-indigo-500 text-sm transition appearance-none">
                                <option value="">Todos los tipos</option>
                                <option value="Concierto">Concierto</option>
                                <option value="Sonata">Sonata</option>
                                <option value="Viola y piano">Viola y piano</option>
                                <option value="Estudios">Estudios</option>
                                <option value="Técnica">Técnica</option>
                                <option value="Iniciación">Iniciación</option>
                            </select>
                        </div>

                        <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" wire:model.live="search"
                                class="block w-full pl-10 pr-3 py-2 sm:py-2.5 border border-gray-300 dark:border-gray-700 rounded-lg sm:rounded-xl bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 placeholder-gray-500 focus:ring-2 focus:ring-indigo-500 text-sm transition"
                                placeholder="Buscar título, compositor...">
                        </div>

                        <button wire:click="$set('soloFavoritas', {{ !$soloFavoritas ? 'true' : 'false' }})"
                            class="flex items-center gap-2 px-4 py-2 sm:py-2.5 rounded-lg sm:rounded-xl transition-all border {{ $soloFavoritas ? 'bg-yellow-100 border-yellow-400 text-yellow-700 dark:bg-yellow-900/30 dark:border-yellow-600 dark:text-yellow-400' : 'bg-gray-50 dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-gray-500' }}">
                            <svg class="w-4 h-4 {{ $soloFavoritas ? 'fill-current' : '' }}" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.54 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.784.57-1.838-.197-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                            <span class="text-xs font-bold uppercase tracking-wider hidden md:inline">Favoritas</span>
                        </button>
                    </div>
                </div>


                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                    @foreach ($partituras as $partitura)
                        <div wire:key="partitura-{{ $partitura->id }}"
                            class="group relative flex flex-col bg-white dark:bg-gray-700 rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100 dark:border-gray-600 overflow-hidden hover:-translate-y-2">
                            <div
                                class="h-32 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center relative">
                                <span
                                    class="absolute top-3 right-3 px-2 py-1 bg-white/20 backdrop-blur-md text-white text-[10px] font-bold rounded-lg uppercase tracking-wider border border-white/30">
                                    {{ $partitura->tipo->nombre ?? 'Sin Tipo' }}
                                </span>
                                <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                                </svg>
                            </div>

                            <div class="p-4 flex-1 flex flex-col">
                                <div class="mb-3 text-center">
                                    <h3
                                        class="text-base sm:text-lg font-bold text-gray-900 dark:text-white leading-tight group-hover:text-indigo-500 transition-colors line-clamp-2">
                                        {{ $partitura->nombre }}
                                    </h3>
                                    <p
                                        class="text-xs sm:text-sm text-indigo-600 dark:text-indigo-400 font-medium line-clamp-1">
                                        {{ $partitura->compositor }}
                                    </p>
                                </div>

                                <div class="mt-auto space-y-3">
                                    <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                        <div
                                            class="flex items-center gap-1 bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded">
                                            <span class="font-semibold text-gray-700 dark:text-gray-300">Estante:</span>
                                            {{ $partitura->estante ?? 'N/A' }}
                                        </div>
                                    </div>

                                    <div
                                        class="flex flex-wrap items-center gap-2 pt-3 border-t border-gray-100 dark:border-gray-600">
                                        <a href="{{ asset('storage/' . $partitura->archivo) }}" target="_blank"
                                            class="flex-1 inline-flex justify-center items-center px-3 py-2 text-xs font-bold rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 transition-all">
                                            PDF
                                        </a>
                                        <div class="flex gap-2">
                                            <button wire:click="toggleFavorite({{ $partitura->id }})"
                                                class="p-2 bg-white dark:bg-gray-800 border {{ $partitura->is_favorite ? 'border-yellow-400 text-yellow-400' : 'border-gray-300 dark:border-gray-700 text-gray-400' }} rounded-lg">
                                                <svg class="h-4 w-4 {{ $partitura->is_favorite ? 'fill-current' : '' }}"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.54 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.784.57-1.838-.197-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                                </svg>
                                            </button>

                                            <a href="{{ route('partituras.edit', ['partitura' => $partitura->id, 'user_id' => request('user_id')]) }}"
                                                class="p-2 bg-white dark:bg-gray-800 border border-indigo-300 rounded-lg text-indigo-700 hover:bg-indigo-50 transition-colors">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <button x-on:click="$dispatch('open-delete-modal', {{ $partitura->id }})"
        class="p-2 bg-white dark:bg-gray-800 border border-red-300 rounded-lg text-red-700 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
    </svg>
</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- PAGINACIÓN --}}
                <div
                    class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-gray-100 dark:border-gray-700 pt-6">

                    <div
                        class="text-sm text-gray-600 dark:text-gray-400 bg-gray-50 dark:bg-gray-900/50 px-4 py-2 rounded-full border border-gray-100 dark:border-gray-800">
                        Página
                        <span class="font-extrabold text-indigo-600 dark:text-indigo-400">
                            {{ $partituras->currentPage() }}
                        </span>
                        de
                        <span class="font-extrabold text-gray-900 dark:text-white">
                            {{ $partituras->lastPage() }}
                        </span>
                    </div>

                    <div class="paginacion-limpia">
                        {{ $partituras->links() }}
                    </div>
                </div>

                <style>
                    /* Ocultamos SOLO el texto informativo, dejando los botones intactos */
                    .paginacion-limpia nav div:first-child p {
                        display: none !important;
                    }

                    /* Aseguramos que los botones sigan siendo clickeables y visibles */
                    .paginacion-limpia nav div:last-child {
                        display: flex !important;
                        justify-content: flex-end !important;
                        width: auto !important;
                    }
                </style>

            </div>
        </div>
        <div x-data="{ open: false, partituraId: null }"
     x-on:open-delete-modal.window="open = true; partituraId = $event.detail"
     x-on:close-delete-modal.window="open = false"
     x-show="open"
     class="fixed inset-0 z-50 overflow-y-auto"
     style="display: none;">

    <div class="fixed inset-0 bg-gray-500 dark:bg-gray-900 bg-opacity-75 dark:bg-opacity-90 transition-opacity"></div>

    <div class="flex items-center justify-center min-h-screen p-4 text-center">
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900/30 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg leading-6 font-bold text-gray-900 dark:text-white">Eliminar Partitura</h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500 dark:text-gray-400">¿Estás seguro de que quieres eliminar esta partitura? Esta acción no se puede deshacer.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/50 px-6 py-4 sm:flex sm:flex-row-reverse">
                <button type="button"
                        x-on:click="$wire.delete(partituraId).then(() => open = false)"
                        class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                    Eliminar ahora
                </button>
                <button type="button"
                        x-on:click="open = false"
                        class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm transition-colors">
                    Cancelar
                </button>
            </div>
        </div>
    </div>
</div>
    </div>

    {{-- @include('livewire.partituras.create-partitura') --}}
    <livewire:partituras.create-partitura :user="request('user_id') ?? auth()->id()" wire:key="crear-partitura-global" />
</div>
