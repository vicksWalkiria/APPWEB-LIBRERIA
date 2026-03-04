<div class="py-4 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg sm:rounded-xl">
            <div class="p-4 sm:p-6 text-gray-900 dark:text-gray-100">

                <div class="flex flex-col gap-4 sm:gap-6 mb-6 sm:mb-8">
                    <div>
                        <h2 class="text-xl sm:text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white">
                            Biblioteca de <span class="text-indigo-500">Partituras</span>
                        </h2>
                        <div class="mt-3 sm:mt-4">
                            <?php if (isset($component)) { $__componentOriginald411d1792bd6cc877d687758b753742c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald411d1792bd6cc877d687758b753742c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.primary-button','data' => ['xData' => '','xOn:click.prevent' => '$dispatch(\'open-modal\', \'create-partitura-modal\')','class' => 'bg-indigo-600 hover:bg-indigo-700 rounded-lg sm:rounded-xl shadow-lg text-sm sm:text-base py-2 sm:py-2.5 px-3 sm:px-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('primary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-data' => '','x-on:click.prevent' => '$dispatch(\'open-modal\', \'create-partitura-modal\')','class' => 'bg-indigo-600 hover:bg-indigo-700 rounded-lg sm:rounded-xl shadow-lg text-sm sm:text-base py-2 sm:py-2.5 px-3 sm:px-4']); ?>
                                Nueva Partitura
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $attributes = $__attributesOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__attributesOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $component = $__componentOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__componentOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>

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
                            <div
                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>

                        <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" wire:model.live.debounce.300ms="search"
                                class="block w-full pl-10 pr-3 py-2 sm:py-2.5 border border-gray-300 dark:border-gray-700 rounded-lg sm:rounded-xl bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 placeholder-gray-500 focus:ring-2 focus:ring-indigo-500 text-sm transition"
                                placeholder="Buscar título, compositor...">
                        </div>
                        <button wire:click="$set('soloFavoritas', <?php echo e(!$soloFavoritas ? 'true' : 'false'); ?>)"
                            class="flex items-center gap-2 px-4 py-2 sm:py-2.5 rounded-lg sm:rounded-xl transition-all border <?php echo e($soloFavoritas ? 'bg-yellow-100 border-yellow-400 text-yellow-700 dark:bg-yellow-900/30 dark:border-yellow-600 dark:text-yellow-400' : 'bg-gray-50 dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-gray-500'); ?>">
                            <svg class="w-4 h-4 <?php echo e($soloFavoritas ? 'fill-current' : ''); ?>" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.54 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.784.57-1.838-.197-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                            <span class="text-xs font-bold uppercase tracking-wider hidden md:inline">Favoritas</span>
                        </button>
                        <!-- Toggle tema oscuro/claro -->
                        <div class="flex items-center justify-end w-full sm:w-auto">
                            <button id="dark-mode-toggle" wire:ignore type="button"
                                class="inline-flex items-center gap-2 p-2 sm:p-2.5 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">

                                <svg id="icon-sun" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                    class="h-5 w-5 hidden text-yellow-500">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                                </svg>

                                <svg id="icon-moon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                                </svg>

                                <span class="hidden sm:inline font-medium text-sm">Tema</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $partituras; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partitura): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div
                            class="group relative flex flex-col bg-white dark:bg-gray-700 rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100 dark:border-gray-600 overflow-hidden hover:-translate-y-2">
                            <div
                                class="h-32 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center relative">
                                <span
                                    class="absolute top-3 right-3 px-2 py-1 bg-white/20 backdrop-blur-md text-white text-[10px] font-bold rounded-lg uppercase tracking-wider border border-white/30">
                                    <?php echo e($partitura->tipo->nombre ?? 'Sin Tipo'); ?>

                                </span>
                                <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                                </svg>
                            </div>

                            <div class="p-3 sm:p-4 lg:p-5 flex-1 flex flex-col">
                                <div class="group relative flex flex-col bg-white dark:bg-gray-700 ...">
                                    <div class="p-3 sm:p-4 lg:p-5 flex-1 flex flex-col">
                                        <div class="mb-2 sm:mb-3 text-center">
                                            <h3
                                                class="text-base sm:text-lg font-bold text-gray-900 dark:text-white leading-tight group-hover:text-indigo-500 transition-colors line-clamp-2">
                                                <?php echo e($partitura->nombre); ?>

                                            </h3>
                                            <p
                                                class="text-xs sm:text-sm text-indigo-600 dark:text-indigo-400 font-medium line-clamp-1">
                                                <?php echo e($partitura->compositor); ?>

                                            </p>
                                        </div>

                                    </div>
                                </div>

                                <div class="mt-auto space-y-2 sm:space-y-3">
                                    <div
                                        class="flex items-center gap-2 sm:gap-3 text-xs text-gray-500 dark:text-gray-400">
                                        <div
                                            class="flex items-center gap-1 bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded text-xs sm:text-xs">
                                            <span class="font-semibold text-gray-700 dark:text-gray-300">Estante:</span>
                                            <?php echo e($partitura->estante ?? 'N/A'); ?>

                                        </div>
                                    </div>

                                    <div
                                        class="flex flex-wrap items-center gap-2 pt-2 sm:pt-3 border-t border-gray-100 dark:border-gray-600">

                                        <a href="<?php echo e(Storage::url($partitura->archivo_pdf)); ?>" target="_blank"
                                            class="flex-1 inline-flex justify-center items-center px-3 py-2 text-xs font-bold rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 transition-all">
                                            PDF
                                        </a>

                                        <div class="flex gap-2 w-full sm:w-auto">
                                            <button wire:click="toggleFavorite(<?php echo e($partitura->id); ?>)"
                                                class="flex-1 sm:flex-none inline-flex justify-center items-center px-3 py-2 bg-white dark:bg-gray-800 border <?php echo e($partitura->is_favorite ? 'border-yellow-400' : 'border-gray-300 dark:border-gray-700'); ?> rounded-lg transition-all">
                                                <svg class="h-4 w-4 <?php echo e($partitura->is_favorite ? 'text-yellow-400 fill-current' : 'text-gray-400'); ?>"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.54 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.784.57-1.838-.197-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                                </svg>
                                            </button>

                                            <a href="<?php echo e(route('partituras.edit', $partitura)); ?>"
                                                class="flex-1 sm:flex-none inline-flex justify-center items-center gap-1.5 px-3 py-2 bg-white dark:bg-gray-800 border border-indigo-300 dark:border-indigo-900 rounded-lg text-indigo-700 hover:bg-indigo-50 dark:hover:bg-indigo-900 transition-all text-xs font-semibold">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                <span class="hidden sm:inline">Editar</span>
                                            </a>

                                            <button wire:click="delete(<?php echo e($partitura->id); ?>)"
                                                wire:confirm="¿Seguro que quieres borrar esta partitura?"
                                                class="flex-1 sm:flex-none inline-flex justify-center items-center gap-1.5 px-3 py-2 bg-white dark:bg-gray-800 border border-red-300 dark:border-red-900 rounded-lg text-red-700 hover:bg-red-50 dark:hover:bg-red-900 transition-all text-xs font-semibold">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                <span class="hidden sm:inline">Eliminar</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="mt-6">
                    <?php echo e($partituras->links()); ?>

                </div>
            </div>
        </div>
    </div>
    <?php echo $__env->make('livewire.partituras.create-partitura', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script>
        (function() {
            const btn = document.getElementById('dark-mode-toggle');
            if (!btn) return;
            const iconSun = document.getElementById('icon-sun');
            const iconMoon = document.getElementById('icon-moon');
            const darkClass = 'dark';
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const saved = localStorage.getItem('theme');
            const root = document.documentElement;
            const isDark = saved ? saved === 'dark' : prefersDark;

            function updateIcons(dark) {
                if (iconSun) iconSun.classList.toggle('hidden', !dark);
                if (iconMoon) iconMoon.classList.toggle('hidden', dark);
                btn.setAttribute('aria-pressed', dark);
            }

            function apply(dark) {
                if (dark) root.classList.add(darkClass);
                else root.classList.remove(darkClass);
                updateIcons(dark);
            }

            apply(isDark);

            btn.addEventListener('click', function() {
                const dark = root.classList.toggle(darkClass);
                localStorage.setItem('theme', dark ? 'dark' : 'light');
                updateIcons(dark);
            });
        })();
    </script>
</div>
<?php /**PATH C:\Users\marco\Desktop\walkiriaapps\Libreria\APPWEB-LIBRERIA\resources\views/livewire/partituras/index.blade.php ENDPATH**/ ?>