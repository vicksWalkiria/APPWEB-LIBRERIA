<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-900 dark:text-white leading-tight">
            Editar Partitura
        </h2>
    </x-slot>

    <div class="py-4 sm:py-6 lg:py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg sm:rounded-2xl shadow p-4 sm:p-6 lg:p-8">
                <form wire:submit.prevent="update" class="space-y-4 sm:space-y-6">
                    <div>
                        <x-input-label for="nombre" value="Título de la obra" class="text-xs font-bold text-gray-500 uppercase" />
                        <x-text-input wire:model="nombre" id="nombre" class="block w-full bg-gray-50 dark:bg-gray-900 border-none rounded-lg sm:rounded-xl py-2 sm:py-3 mt-1 text-sm sm:text-base" type="text" placeholder="Ej: Claro de Luna" />
                        <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div>
                            <x-input-label for="compositor" value="Compositor" class="text-xs font-bold text-gray-500 uppercase" />
                            <x-text-input wire:model="compositor" id="compositor" class="block w-full bg-gray-50 dark:bg-gray-900 border-none rounded-lg sm:rounded-xl py-2 sm:py-3 mt-1 text-sm sm:text-base" type="text" placeholder="Ej: Beethoven" />
                            <x-input-error :messages="$errors->get('compositor')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="tipo_partitura_id" value="Tipo de Partitura" class="text-xs font-bold text-gray-500 uppercase" />
                            <select wire:model="tipo_partitura_id" id="tipo_partitura_id" 
                                class="block w-full bg-gray-50 dark:bg-gray-900 border-none rounded-lg sm:rounded-xl py-2 sm:py-3 mt-1 text-xs sm:text-sm text-gray-500 focus:ring-2 focus:ring-indigo-500">
                                <option value="">Selecciona un tipo...</option>
                                @foreach($tipos as $tipo)
                                    <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('tipo_partitura_id')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="estante" value="Estante / Ubicación" class="text-xs font-bold text-gray-500 uppercase" />
                        <x-text-input wire:model="estante" id="estante" class="block w-full bg-gray-50 dark:bg-gray-900 border-none rounded-lg sm:rounded-xl py-2 sm:py-3 mt-1 text-sm sm:text-base" type="text" placeholder="Ej: A-12" />
                    </div>

                    <div>
                        <x-input-label value="Documento PDF" class="text-xs font-bold text-gray-500 uppercase mb-2" />
                        <label class="flex flex-col w-full h-24 sm:h-32 border-2 border-dashed border-gray-200 dark:border-gray-700 rounded-2xl sm:rounded-3xl cursor-pointer hover:bg-indigo-50/30 dark:hover:bg-gray-700/30 transition-all">
                            <div class="flex flex-col items-center justify-center pt-3 sm:pt-5">
                                <svg class="w-6 sm:w-8 h-6 sm:h-8 text-indigo-500 mb-1 sm:mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <p class="text-xs sm:text-sm text-gray-500 font-bold">{{ $archivo_nuevo ? 'PDF seleccionado' : 'Haz clic para cambiar el PDF' }}</p>
                                @if ($archivo_nuevo)
                                    <span class="text-xs text-green-500 mt-0.5 sm:mt-1 font-bold line-clamp-1">{{ $archivo_nuevo->getClientOriginalName() }}</span>
                                @else
                                    <span class="text-xs text-gray-400 mt-0.5 sm:mt-1">PDF actual: {{ basename($partitura->archivo_pdf) }}</span>
                                @endif
                            </div>
                            <input type="file" wire:model="archivo_nuevo" class="hidden" accept="application/pdf" />
                        </label>
                        <x-input-error :messages="$errors->get('archivo_nuevo')" class="mt-1" />
                    </div>

                    <div class="flex flex-col sm:flex-row justify-between gap-2 sm:gap-4 pt-4 sm:pt-6 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('partituras.index') }}" class="text-center text-xs font-bold text-gray-400 uppercase px-4 py-2 sm:py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-all">
                            Cancelar
                        </a>
                        <button type="submit" class="bg-indigo-600 text-white px-6 sm:px-8 py-2.5 sm:py-3 rounded-lg sm:rounded-xl shadow-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all text-xs sm:text-sm font-bold">
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
