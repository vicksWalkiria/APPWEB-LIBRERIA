<div> <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                        <div>
                            <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white">
                                Biblioteca de Partituras
                            </h2>
                            <x-primary-button wire:click="showCreateModal" class="mt-4">
                                Nueva Partitura
                            </x-primary-button>
                        </div>
                        
                        <div class="relative w-full md:w-96">
                            <input type="text" class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-900 text-gray-300 focus:ring-indigo-500 sm:text-sm" placeholder="Buscar...">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                        @foreach(range(1, 4) as $item)
                        <div class="group relative flex flex-col bg-white dark:bg-gray-700 rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100 dark:border-gray-600 overflow-hidden hover:-translate-y-2">
                            <div class="h-32 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center relative">
                                <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" /></svg>
                            </div>
                            <div class="p-5 flex-1 flex flex-col">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white leading-tight uppercase">Claro de Luna</h3>
                                <p class="text-sm text-indigo-600 dark:text-indigo-400 font-medium">L. van Beethoven</p>
                                <div class="mt-4 flex gap-2 pt-2 border-t border-gray-100 dark:border-gray-600">
                                    <button class="flex-1 bg-indigo-600 text-white text-xs font-bold py-2 rounded-xl">Abrir PDF</button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="create-partitura" :show="$showingModal" focusable>
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Añadir Nueva Partitura</h2>
            <div class="mt-6 space-y-4">
                <div>
                    <x-input-label for="titulo" value="Título de la obra" />
                    <x-text-input id="titulo" class="block mt-1 w-full" type="text" />
                </div>
                <div>
                    <x-input-label for="autor" value="Compositor" />
                    <x-text-input id="autor" class="block mt-1 w-full" type="text" />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="estante" value="Estante" />
                        <x-text-input id="estante" class="block mt-1 w-full" type="text" />
                    </div>
                    <div>
                        <x-input-label for="caja" value="Caja" />
                        <x-text-input id="caja" class="block mt-1 w-full" type="text" />
                    </div>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button wire:click="$set('showingModal', false)">Cancelar</x-secondary-button>
                <x-primary-button>Guardar Partitura</x-primary-button>
            </div>
        </div>
    </x-modal>
</div> ```