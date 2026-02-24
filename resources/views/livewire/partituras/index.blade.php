<div class="p-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <x-primary-button wire:click="showCreateModal" class="bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-lg shadow-indigo-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Nueva Partitura
            </x-primary-button>
        </div>
        
        <div class="relative w-full md:w-96 group">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center">
                <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </span>
            <input type="text" class="block w-full pl-10 pr-3 py-3 border-none bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 rounded-2xl shadow-sm focus:ring-2 focus:ring-indigo-500 transition-all" placeholder="Buscar por título o compositor...">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @foreach($partituras as $partitura)
        <div class="group relative flex flex-col bg-white dark:bg-gray-800 rounded-3xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100 dark:border-gray-700 overflow-hidden hover:-translate-y-2">
            <div class="h-40 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center relative">
                <span class="absolute top-3 right-3 bg-white/20 backdrop-blur-md text-white text-[10px] font-bold px-2 py-1 rounded-lg uppercase">PDF Online</span>
                <svg class="w-16 h-16 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" /></svg>
            </div>

            <div class="p-6 flex-1 flex flex-col">
                <h3 class="text-xl font-extrabold text-gray-900 dark:text-white leading-tight mb-1 uppercase tracking-tight">{{ $partitura->titulo }}</h3>
                <p class="text-sm text-indigo-500 font-semibold mb-5">{{ $partitura->autor }}</p>

                <div class="flex gap-2 mb-6">
                    <div class="flex items-center gap-1.5 bg-gray-50 dark:bg-gray-700/50 px-3 py-2 rounded-xl border border-gray-100 dark:border-gray-600">
                        <span class="text-[9px] font-black text-gray-400 uppercase">Estante:</span>
                        <span class="text-xs font-bold text-gray-700 dark:text-gray-200">{{ $partitura->estante ?? '-' }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 bg-gray-50 dark:bg-gray-700/50 px-3 py-2 rounded-xl border border-gray-100 dark:border-gray-600">
                        <span class="text-[9px] font-black text-gray-400 uppercase">Caja:</span>
                        <span class="text-xs font-bold text-gray-700 dark:text-gray-200">{{ $partitura->caja ?? '-' }}</span>
                    </div>
                </div>

                <div class="mt-auto flex gap-2 pt-4 border-t border-gray-50 dark:border-gray-700">
                    <a href="{{ Storage::url($partitura->pdf_path) }}" target="_blank" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold py-3 rounded-xl text-center shadow-lg shadow-indigo-100 dark:shadow-none transition-all">Abrir PDF</a>
                    <button class="p-3 bg-gray-50 dark:bg-gray-700 text-gray-400 rounded-xl hover:text-indigo-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <x-modal name="create-partitura" :show="$showingModal" focusable>
        <form wire:submit.prevent="guardar" class="p-8 bg-white dark:bg-gray-800">
            <div class="flex items-center gap-4 mb-8">
                <div class="p-3 bg-indigo-500 rounded-2xl shadow-lg rotate-3">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                </div>
                <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">Nueva <span class="text-indigo-500">Partitura</span></h2>
            </div>

            <div class="space-y-6">
                <div>
                    <x-input-label for="titulo" value="Título" class="text-xs font-bold text-gray-500 uppercase" />
                    <x-text-input wire:model="titulo" id="titulo" class="block w-full bg-gray-50 dark:bg-gray-900 border-none rounded-xl py-3 mt-1" type="text" placeholder="Ej: Claro de Luna" />
                    <x-input-error :messages="$errors->get('titulo')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="autor" value="Compositor" class="text-xs font-bold text-gray-500 uppercase" />
                    <x-text-input wire:model="autor" id="autor" class="block w-full bg-gray-50 dark:bg-gray-900 border-none rounded-xl py-3 mt-1" type="text" placeholder="Ej: Beethoven" />
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="estante" value="Estante" />
                        <x-text-input wire:model="estante" id="estante" class="block w-full bg-gray-50 dark:bg-gray-900 border-none rounded-xl py-3 mt-1" type="text" />
                    </div>
                    <div>
                        <x-input-label for="caja" value="Caja" />
                        <x-text-input wire:model="caja" id="caja" class="block w-full bg-gray-50 dark:bg-gray-900 border-none rounded-xl py-3 mt-1" type="text" />
                    </div>
                </div>

                <div>
                    <x-input-label value="Documento PDF" class="text-xs font-bold text-gray-500 uppercase mb-2" />
                    <label class="flex flex-col w-full h-32 border-2 border-dashed border-gray-200 dark:border-gray-700 rounded-3xl cursor-pointer hover:bg-indigo-50/30 transition-all">
                        <div class="flex flex-col items-center justify-center pt-5">
                            <svg class="w-8 h-8 text-indigo-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <p class="text-sm text-gray-500 font-bold">Subir archivo</p>
                            @if ($archivo_pdf) <span class="text-xs text-green-500 mt-1 font-bold">{{ $archivo_pdf->getClientOriginalName() }}</span> @endif
                        </div>
                        <input type="file" wire:model="archivo_pdf" class="hidden" accept="application/pdf" />
                    </label>
                    <x-input-error :messages="$errors->get('archivo_pdf')" class="mt-1" />
                </div>
            </div>

            <div class="mt-10 flex justify-end gap-4">
                <button type="button" wire:click="$set('showingModal', false)" class="text-xs font-bold text-gray-400 uppercase">Cancelar</button>
                <x-primary-button class="bg-indigo-600 px-10 py-4 rounded-2xl shadow-xl transform transition hover:scale-[1.03]">Guardar</x-primary-button>
            </div>
        </form>
    </x-modal>
</div>