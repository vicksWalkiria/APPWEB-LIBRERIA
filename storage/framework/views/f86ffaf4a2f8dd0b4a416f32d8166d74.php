<?php $__env->startSection('content'); ?>

<main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

        <div class="flex items-center gap-6 mb-6">
            <div class="w-20 h-20 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 text-2xl font-bold">
                UD
            </div>

            <div>
                <h2 class="text-2xl font-semibold text-gray-800">Usuario Demo</h2>
                <p class="text-gray-500">usuario@email.com</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
            <div>
                <span class="text-gray-500">Rol:</span>
                <p class="font-medium">Administrador</p>
            </div>

            <div>
                <span class="text-gray-500">Estado:</span>
                <p class="font-medium text-green-600">Activo</p>
            </div>

            <div>
                <span class="text-gray-500">Fecha de registro:</span>
                <p class="font-medium">01/01/2024</p>
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <a href="<?php echo e(route('users.edit', 1)); ?>"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg text-sm">
                Editar
            </a>

            <a href="<?php echo e(route('users.index')); ?>"
                class="border border-gray-300 hover:bg-gray-50 px-5 py-2 rounded-lg text-sm">
                Volver
            </a>
        </div>

    </div>

</main>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\YAHIA EL HAIDADI\Documents\practicas\Proyectos\APPWEB-LIBRERIA\resources\views\users\show.blade.php ENDPATH**/ ?>