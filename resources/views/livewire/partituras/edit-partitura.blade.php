<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-2xl sm:rounded-3xl border border-gray-100 dark:border-gray-700">
            <div class="p-8">
                <div class="flex items-center gap-4 mb-10">
                    <div class="p-4 bg-amber-500 rounded-2xl shadow-lg shadow-amber-200 dark:shadow-none">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                            Editar <span class="text-amber-500">Partitura</span>
                        </h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Modifica los detalles de la obra seleccionada</p>
                    </div>
                </div>

                <form wire:submit.prevent="update" class="space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="col-span-2 md:col-span-1">
                            <x-input-label for="nombre" value="Título de la obra" class="text-xs font-bold text-gray-500 uppercase ml-1 mb-2" />
                            <x-text-input wire:model="nombre" id="nombre" class="block w-full bg-gray-50 dark:bg-gray-900 border-gray-200 dark:border-gray-700 rounded-2xl py-3 px-4 focus:ring-amber-500 focus:border-amber-500" type="text" />
                            <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <x-input-label for="compositor" value="Compositor" class="text-xs font-bold text-gray-500 uppercase ml-1 mb-2" />
                            <x-text-input wire:model="compositor" id="compositor" class="block w-full bg-gray-50 dark:bg-gray-900 border-gray-200 dark:border-gray-700 rounded-2xl py-3 px-4 focus:ring-amber-500 focus:border-amber-500" type="text" />
                            <x-input-error :messages="$errors->get('compositor')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="estante" value="Estante / Ubicación" class="text-xs font-bold text-gray-500 uppercase ml-1 mb-2" />
                            <x-text-input wire:model="estante" id="estante" class="block w-full bg-gray-50 dark:bg-gray-900 border-gray-200 dark:border-gray-700 rounded-2xl py-3 px-4 focus:ring-amber-500 focus:border-amber-500" type="text" placeholder="Ej: Pasillo 3, Fila B" />
                        </div>

                        <div>
                            <x-input-label for="tipo_partitura_id" value="Categoría" class="text-xs font-bold text-gray-500 uppercase ml-1 mb-2" />
                            <select wire:model="tipo_partitura_id" id="tipo_partitura_id" class="block w-full bg-gray-50 dark:bg-gray-900 border-gray-200 dark:border-gray-700 rounded-2xl py-3 px-4 focus:ring-amber-500 focus:border-amber-500 text-gray-700 dark:text-gray-300">
                                <option value="">Selecciona un tipo...</option>
                                @foreach($tipos as $tipo)
                                    <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('tipo_partitura_id')" class="mt-2" />
                        </div>
                    </div>

                    <div class="pt-4">
                        <x-input-label value="Documento PDF" class="text-xs font-bold text-gray-500 uppercase ml-1 mb-3" />

                        <div class="flex items-center gap-4 p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-2xl border border-indigo-100 dark:border-indigo-800 mb-4">
                            <svg class="w-8 h-8 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h6a2 2 0 002-2V6.414A2 2 0 0016.414 5L14 2.586A2 2 0 0012.586 2H9z" />
                            </svg>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-indigo-900 dark:text-indigo-300 truncate">Archivo actual</p>
                                <p class="text-xs text-indigo-500 truncate">{{ basename($partitura->archivo_pdf) }}</p>
                            </div>
                        </div>

                        <label class="group flex flex-col w-full h-32 border-2 border-dashed border-gray-200 dark:border-gray-700 rounded-3xl cursor-pointer hover:border-amber-400 hover:bg-amber-50/30 transition-all duration-300">
                            <div class="flex flex-col items-center justify-center pt-7">
                                <p class="text-sm text-gray-500 group-hover:text-amber-600 font-bold transition-colors">
                                    {{ $archivo_nuevo ? 'Nuevo archivo listo' : 'Click para reemplazar el PDF' }}
                                </p>
                                @if($archivo_nuevo)
                                    <span class="text-[10px] text-amber-500 font-bold mt-1 uppercase tracking-widest">{{ $archivo_nuevo->getClientOriginalName() }}</span>
                                @endif
                            </div>
                            <input type="file" wire:model="archivo_nuevo" class="hidden" accept="application/pdf" />
                        </label>
                        <x-input-error :messages="$errors->get('archivo_nuevo')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('partituras.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition-colors uppercase tracking-widest">
                            Cancelar cambios
                        </a>

                        <x-primary-button class="bg-amber-500 hover:bg-amber-600 px-12 py-4 rounded-2xl shadow-xl shadow-amber-200 dark:shadow-none transform active:scale-95 transition-all">
                            Actualizar Obra
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
