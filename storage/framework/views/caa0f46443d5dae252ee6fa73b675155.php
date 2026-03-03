<?php
use App\Models\Partitura;
use App\Models\TipoPartitura;
use Livewire\Volt\Component;

// new class extends Component {
//     public function render():mixed {
//         return view('livewire.dashboard', [
//             'totalPartituras' => Partitura::count(),
//             'totalTipos' => TipoPartitura::count(),
//             'ultimaActualizacion' => Partitura::latest()->first()?->created_at->diffForHumans() ?? 'N/A',
//         ]);
//     }
// };
?>

<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex flex-col gap-4 sm:gap-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-start gap-3 sm:gap-4">
                    <div class="p-2 sm:p-3 bg-indigo-50 dark:bg-gray-800 rounded-lg sm:rounded-xl shadow-sm flex-shrink-0">
                        <svg class="w-6 sm:w-8 h-6 sm:h-8 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                        </svg>
                    </div>

                    <div class="flex-1 min-w-0">
                        <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900 dark:text-white line-clamp-2">Lifehouse <span class="text-indigo-500">Biblioteca Musical</span></h1>
                        <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1">Panel profesional · Gestiona partituras y catálogos con precisión</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-4 w-full sm:w-auto">
                    <div class="text-right flex-1 sm:flex-none">
                        <p class="text-xs sm:text-sm text-gray-500">Bienvenido,</p>
                        <p class="font-semibold text-sm sm:text-base text-gray-900 dark:text-white line-clamp-1"><?php echo e(Auth::user()->name); ?></p>
                    </div>
                </div>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-4 sm:py-6 min-h-[calc(100vh-160px)] bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-4 sm:mb-6">
                <div class="bg-white dark:bg-gray-800 p-4 sm:p-6 rounded-lg sm:rounded-2xl shadow">
                    <p class="text-xs sm:text-sm text-gray-500">Partituras totales</p>
                    <p class="mt-2 text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">-</p>
                </div>

                <div class="bg-white dark:bg-gray-800 p-4 sm:p-6 rounded-lg sm:rounded-2xl shadow">
                    <p class="text-xs sm:text-sm text-gray-500">Tipos de partitura</p>
                    <p class="mt-2 text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">-</p>
                </div>

                <div class="bg-white dark:bg-gray-800 p-4 sm:p-6 rounded-lg sm:rounded-2xl shadow">
                    <p class="text-xs sm:text-sm text-gray-500">Últimas añadidas</p>
                    <p class="mt-2 text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">-</p>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg sm:rounded-2xl shadow p-4 sm:p-6">
                <h2 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-white mb-4">Biblioteca</h2>
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('partituras.index', []);

$key = null;

$key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-115912980-0', null);

$__html = app('livewire')->mount($__name, $__params, $key);

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\marco\Desktop\walkiriaapps\Libreria\APPWEB-LIBRERIA\resources\views/dashboard.blade.php ENDPATH**/ ?>