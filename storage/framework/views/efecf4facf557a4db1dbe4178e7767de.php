<?php $__env->startSection('title','Usuarios'); ?>

<?php $__env->startSection('content'); ?>

<main x-data="{search:'', role:'', status:''}" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <?php
        // coger todos los usuarios de la base de datos para mostrar (solo lectura)
        $users = \App\Models\User::all()->map(function($u) {
            // el modelo no lleva rol/estado; creamos valores de ejemplo
            $u->role   = 'Cliente';
            $u->status = $u->email_verified_at ? 'Activo' : 'Inactivo';
            return $u;
        });
    ?>

    <!-- HEADER -->
    <header class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Gestión de Usuarios <span class="text-indigo-500">(<?php echo e($users->count()); ?>)</span>
            </h1>

            <p class="text-gray-500 mt-2 text-sm">
                Panel de administración para visualizar, buscar y gestionar usuarios del sistema.
            </p>
        </div>

        <div class="flex gap-3">
            <a href="<?php echo e(route('users.create')); ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium shadow-sm transition focus:ring-2 focus:ring-indigo-500 flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Nuevo Usuario
            </a>

            <button
                type="button"
                class="border border-gray-300 hover:bg-gray-50 text-gray-700 px-5 py-2.5 rounded-lg text-sm font-medium transition flex items-center gap-1"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12v8m0 0l-3-3m3 3l3-3M12 4v8" />
                </svg>
                Exportar
            </button>
        </div>

    </header>

    <!-- FILTROS -->
    <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Buscar usuario
                </label>

                <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input
                    x-model="search"
                    type="text"
                    placeholder="Nombre o email..."
                    class="block w-full pl-10 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                >
            </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Rol
                </label>

                <select x-model="role"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                >
                    <option value="">Todos</option>
                    <option>Administrador</option>
                    <option>Empleado</option>
                    <option>Cliente</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Estado
                </label>

                <select x-model="status"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                >
                    <option value="">Todos</option>
                    <option>Activo</option>
                    <option>Inactivo</option>
                </select>
            </div>

        </div>

    </section>

    <!-- TABLA -->
    <section class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-h-[60vh] overflow-y-auto">

        <div class="overflow-x-auto">

            <table class="min-w-full text-sm text-gray-700">

                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500 sticky top-0 z-10">

                    <tr>
                        <th scope="col" class="px-6 py-4 text-left">Usuario</th>
                        <th scope="col" class="px-6 py-4 text-left">Email</th>
                        <th scope="col" class="px-6 py-4 text-left">Rol</th>
                        <th scope="col" class="px-6 py-4 text-left">Estado</th>
                        <th scope="col" class="px-6 py-4 text-center">Acciones</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-50 transition cursor-pointer" x-show="(search=='' || <?php echo e(\Illuminate\Support\Js::from(strtolower($user->name))); ?>.includes(search.toLowerCase()) || <?php echo e(\Illuminate\Support\Js::from(strtolower($user->email))); ?>.includes(search.toLowerCase())) && (role=='' || role=='<?php echo e($user->role); ?>') && (status=='' || status=='<?php echo e($user->status); ?>')">

                        <td class="px-6 py-4 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-semibold">
                                <?php echo e(strtoupper(substr($user->name,0,1))); ?><?php echo e(strtoupper(substr(strstr($user->name,' '),1,1))); ?>

                            </div>
                            <span class="font-medium text-gray-800">
                                <?php echo e($user->name); ?>

                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <?php echo e($user->email); ?>

                        </td>

                        <td class="px-6 py-4">
                            <?php echo e($user->role); ?>

                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs font-medium <?php echo e($user->status=='Activo' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600'); ?> rounded-full">
                                <?php echo e($user->status); ?>

                            </span>
                        </td>

                        <td class="px-6 py-4 text-center space-x-2">
                            <button title="Editar" class="text-indigo-600 hover:text-indigo-800">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5m-7-7l6 6m0 0l-6 6m6-6H3" />
                                </svg>
                            </button>
                            <button title="Eliminar" class="text-red-600 hover:text-red-800">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </td>

                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($users->isEmpty()): ?>
                        <tr>
                            <td colspan="5" class="py-6 text-center text-gray-500">No hay usuarios registrados.</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>

            </table>

        </div>

        <!-- PAGINACIÓN VISUAL -->
        <div class="flex items-center justify-between px-6 py-4 border-t border-gray-100">

            <span class="text-sm text-gray-500">
                Mostrando 1-<?php echo e(count($users)); ?> de <?php echo e(count($users)); ?> usuarios
            </span>

            <div class="flex gap-2">
                
                <button class="px-3 py-1 border rounded text-sm hover:bg-gray-50">Anterior</button>
                <button class="px-3 py-1 bg-indigo-600 text-white rounded text-sm">1</button>
                <button class="px-3 py-1 border rounded text-sm hover:bg-gray-50">Siguiente</button>
            </div>

        </div>

    </section>

</main>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\YAHIA EL HAIDADI\Documents\practicas\Proyectos\APPWEB-LIBRERIA\resources\views\users\index.blade.php ENDPATH**/ ?>