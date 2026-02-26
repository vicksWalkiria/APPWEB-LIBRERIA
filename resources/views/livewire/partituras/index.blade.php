<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                    <div>
                        <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white">
                            Biblioteca de <span class="text-indigo-500">Partituras</span>
                        </h2>
                        <div class="mt-4">
                            <x-primary-button x-data=""
                                x-on:click.prevent="$dispatch('open-modal', 'create-partitura-modal')"
                                class="bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-lg">
                                Nueva Partitura
                            </x-primary-button>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
                        <div class="relative w-full md:w-48">
                            <select wire:model.live="filtroTipo" 
                                class="block w-full pl-3 pr-10 py-2.5 border border-gray-300 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-900 text-gray-500 focus:ring-2 focus:ring-indigo-500 sm:text-sm transition appearance-none">
                                <option value="">Todos los tipos</option>
                                <option value="Concierto">Concierto</option>
                                <option value="Sonata">Sonata</option>
                                <option value="Viola y piano">Viola y piano</option>
                                <option value="Estudios">Estudios</option>
                                <option value="Técnica">Técnica</option>
                                <option value="Iniciación">Iniciación</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                        </div>

                        <div class="relative w-full md:w-80">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" wire:model.live="search"
                                class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-900 text-gray-300 placeholder-gray-500 focus:ring-2 focus:ring-indigo-500 sm:text-sm transition"
                                placeholder="Buscar título, compositor...">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach ($partituras as $partitura)
                        <div class="group relative flex flex-col bg-white dark:bg-gray-700 rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100 dark:border-gray-600 overflow-hidden hover:-translate-y-2">
                            <div class="h-32 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center relative">
                                <span class="absolute top-3 right-3 px-2 py-1 bg-white/20 backdrop-blur-md text-white text-[10px] font-bold rounded-lg uppercase tracking-wider border border-white/30">
                                    {{ $partitura->tipo->nombre ?? 'Sin Tipo' }}
                                </span>
                                <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                                </svg>
                            </div>

                            <div class="p-5 flex-1 flex flex-col">
                                <div class="mb-2">
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white leading-tight group-hover:text-indigo-500 transition-colors">
                                        {{ $partitura->nombre }}
                                    </h3>
                                    <p class="text-sm text-indigo-600 dark:text-indigo-400 font-medium">{{ $partitura->compositor }}</p>
                                </div>

                                <div class="mt-auto space-y-3">
                                    <div class="flex items-center gap-3 text-xs text-gray-500 dark:text-gray-400">
                                        <div class="flex items-center gap-1 bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded">
                                            <span class="font-semibold text-gray-700 dark:text-gray-300">Estante:</span>
                                            {{ $partitura->estante ?? 'N/A' }}
                                        </div>
                                    </div>

                                    <div class="flex gap-2 pt-2 border-t border-gray-100 dark:border-gray-600">
                                        <a href="{{ Storage::url($partitura->archivo_pdf) }}" target="_blank"
                                            class="flex-1 inline-flex justify-center items-center px-4 py-2 text-xs font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 transition-all">
                                            Abrir PDF
                                        </a>
                                        
                                        <a href="{{ route('partituras.edit', $partitura) }}" 
                                            class="inline-flex items-center p-2 border border-indigo-300 dark:border-indigo-900 rounded-xl text-indigo-600 hover:bg-indigo-50 transition-all">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <button wire:click="delete({{ $partitura->id }})"
                                            wire:confirm="¿Seguro que quieres borrar esta partitura?"
                                            class="inline-flex items-center p-2 border border-red-300 dark:border-red-900 rounded-xl text-red-600 hover:bg-red-50 transition-all">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @include('livewire.partituras.create-partitura')
</div>