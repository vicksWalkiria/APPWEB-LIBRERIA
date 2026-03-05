<div class="py-8 sm:py-12 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl shadow-gray-200/50 dark:shadow-none p-6 sm:p-10">

            <header class="mb-6">
                <h1 class="font-bold text-xl sm:text-2xl text-gray-900 dark:text-white leading-tight">Editar Partitura</h1>
            </header>

            <form wire:submit.prevent="update" class="space-y-8">

                <div class="space-y-6">
                    <h3 class="text-sm font-black uppercase tracking-widest text-indigo-600 dark:text-indigo-400 border-b border-indigo-50 dark:border-gray-700 pb-2">
                        Información General
                    </h3>

                    <div>
                        <x-input-label for="nombre" value="Título de la obra" class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase ml-1" />
                        <x-text-input wire:model="nombre" id="nombre" class="block w-full bg-gray-50 dark:bg-gray-900 border-2 border-transparent focus:border-indigo-500 rounded-xl py-3 mt-1.5 shadow-sm" type="text" placeholder="Ej: Claro de Luna" />
                        <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="compositor" value="Compositor" class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase ml-1" />
                            <x-text-input wire:model="compositor" id="compositor" class="block w-full bg-gray-50 dark:bg-gray-900 border-2 border-transparent focus:border-indigo-500 rounded-xl py-3 mt-1.5 shadow-sm" type="text" placeholder="Ej: Beethoven" />
                            <x-input-error :messages="$errors->get('compositor')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="tipo_partitura_id" value="Tipo de Partitura" class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase ml-1" />
                            <select wire:model="tipo_partitura_id" id="tipo_partitura_id"
                                class="block w-full bg-gray-50 dark:bg-gray-900 border-2 border-transparent focus:border-indigo-500 rounded-xl py-3 mt-1.5 text-sm text-gray-700 dark:text-gray-300 shadow-sm transition-all">
                                <option value="">Selecciona un tipo...</option>
                                @foreach($tipos as $tipo)
                                    <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('tipo_partitura_id')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <div class="space-y-6 pt-4">
                    <h3 class="text-sm font-black uppercase tracking-widest text-indigo-600 dark:text-indigo-400 border-b border-indigo-50 dark:border-gray-700 pb-2">
                        Almacenamiento
                    </h3>

                    <div>
                        <x-input-label for="estante" value="Estante / Ubicación" class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase ml-1" />
                        <x-text-input wire:model="estante" id="estante" class="block w-full bg-gray-50 dark:bg-gray-900 border-2 border-transparent focus:border-indigo-500 rounded-xl py-3 mt-1.5 shadow-sm" type="text" placeholder="Ej: A-12" />
                    </div>

                    <div>
                        <x-input-label value="Documento PDF" class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-3 ml-1" />
                        <label class="group flex flex-col w-full h-40 border-2 border-dashed border-gray-200 dark:border-gray-700 rounded-3xl cursor-pointer hover:border-indigo-500 hover:bg-indigo-50/30 dark:hover:bg-indigo-900/20 transition-all items-center justify-center">
                            <div class="flex flex-col items-center justify-center text-center px-4">
                                <div class="p-3 bg-indigo-50 dark:bg-gray-700 rounded-full group-hover:scale-110 transition-transform mb-3">
                                    <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-300 font-bold">{{ $archivo_nuevo ? '¡Archivo listo!' : 'Haz clic para subir un nuevo PDF' }}</p>
                                @if ($archivo_nuevo)
                                    <span class="text-xs text-indigo-500 mt-1 font-medium">{{ $archivo_nuevo->getClientOriginalName() }}</span>
                                @else
                                    <span class="text-xs text-gray-400 mt-1">PDF actual: {{ basename($partitura->archivo_pdf) }}</span>
                                @endif
                            </div>
                            <input type="file" wire:model="archivo_nuevo" class="hidden" accept="application/pdf" />
                        </label>
                        <x-input-error :messages="$errors->get('archivo_nuevo')" class="mt-2" />
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-end gap-4 pt-8 border-t border-gray-100 dark:border-gray-700">
                    <a href="{{ route('partituras.index') }}"
                       class="w-full sm:w-auto text-center text-xs font-black text-gray-400 uppercase tracking-widest px-6 py-4 rounded-xl hover:text-red-500 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="w-full sm:w-auto bg-indigo-600 text-white px-10 py-4 rounded-2xl shadow-lg shadow-indigo-200 dark:shadow-none hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-500/50 transition-all text-sm font-bold">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
