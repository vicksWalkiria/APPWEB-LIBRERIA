<div>
    <x-modal name="create-partitura-modal" :show="$showingModal" focusable>
        <form wire:submit.prevent="guardar" class="p-8 bg-white dark:bg-gray-800">
            <div class="flex items-center gap-4 mb-8">
                <div class="p-3 bg-indigo-500 rounded-2xl shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">Nueva <span class="text-indigo-500">Partitura</span></h2>
            </div>

            <div class="space-y-6">
                <div>
                    <x-input-label for="nombre" value="Título de la obra" class="text-xs font-bold text-gray-500 uppercase" />
                    <x-text-input wire:model="nombre" id="nombre" class="block w-full bg-gray-50 dark:bg-gray-900 border-none rounded-xl py-3 mt-1" type="text" placeholder="Ej: Claro de Luna" />
                    <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="compositor" value="Compositor" class="text-xs font-bold text-gray-500 uppercase" />
                        <x-text-input wire:model="compositor" id="compositor" class="block w-full bg-gray-50 dark:bg-gray-900 border-none rounded-xl py-3 mt-1" type="text" placeholder="Ej: Beethoven" />
                        <x-input-error :messages="$errors->get('compositor')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="tipo_partitura_id" value="Tipo de Partitura" class="text-xs font-bold text-gray-500 uppercase" />
                        <select wire:model="tipo_partitura_id" id="tipo_partitura_id" 
                            class="block w-full bg-gray-50 dark:bg-gray-900 border-none rounded-xl py-3 mt-1 text-gray-500 focus:ring-2 focus:ring-indigo-500">
                            <option value="">Selecciona un tipo...</option>
                            @foreach($tipos_db as $tipo)
                                <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('tipo_partitura_id')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="estante" value="Estante / Ubicación" class="text-xs font-bold text-gray-500 uppercase" />
                    <x-text-input wire:model="estante" id="estante" class="block w-full bg-gray-50 dark:bg-gray-900 border-none rounded-xl py-3 mt-1" type="text" placeholder="Ej: A-12" />
                </div>

                <div>
                    <x-input-label value="Documento PDF" class="text-xs font-bold text-gray-500 uppercase mb-2" />
                    <label class="flex flex-col w-full h-32 border-2 border-dashed border-gray-200 dark:border-gray-700 rounded-3xl cursor-pointer hover:bg-indigo-50/30 transition-all">
                        <div class="flex flex-col items-center justify-center pt-5">
                            <svg class="w-8 h-8 text-indigo-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <p class="text-sm text-gray-500 font-bold">Haz clic para subir el PDF</p>
                            @if ($archivo_pdf)
                                <span class="text-xs text-green-500 mt-1 font-bold">{{ $archivo_pdf->getClientOriginalName() }}</span>
                            @endif
                        </div>
                        <input type="file" wire:model="archivo_pdf" class="hidden" accept="application/pdf" />
                    </label>
                    <x-input-error :messages="$errors->get('archivo_pdf')" class="mt-1" />
                </div>
            </div>

            <div class="mt-10 flex justify-end gap-4">
                <button type="button" x-on:click="$dispatch('close-modal', 'create-partitura-modal')" class="text-xs font-bold text-gray-400 uppercase">Cancelar</button>
                <x-primary-button class="bg-indigo-600 px-10 py-4 rounded-2xl shadow-xl">Guardar Partitura</x-primary-button>
            </div>
        </form>
    </x-modal>
</div>