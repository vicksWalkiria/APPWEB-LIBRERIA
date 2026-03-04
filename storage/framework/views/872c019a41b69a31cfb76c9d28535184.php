<form action="<?php echo e($action ?? '#'); ?>" method="POST" class="space-y-8">
    <?php echo csrf_field(); ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($method)): ?>
        <?php echo method_field($method); ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nombre <span class="text-red-500">*</span></label>
        <input id="name" name="name" type="text"
                value="<?php echo e(old('name', $user->name ?? '')); ?>"
                autocomplete="name"
                required
                class="form-input">
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
        <input id="email" name="email" type="email"
                value="<?php echo e(old('email', $user->email ?? '')); ?>"
                autocomplete="email"
                required
                class="form-input">
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Contraseña <?php echo e(isset($user) ? '' : ' '); ?><span class="text-red-500">*</span></label>
        <input id="password" name="password" type="password"
                placeholder="<?php echo e(isset($user) ? 'Dejar en blanco para conservar' : '********'); ?>"
                autocomplete="new-password"
                <?php echo e(empty($method) || strtoupper($method) !== 'PUT' ? 'required' : ''); ?>

                class="form-input">
    </div>

    <div>
        <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Rol <span class="text-red-500">*</span></label>
        <select id="role" name="role" required class="form-input">
            <option value="" disabled <?php echo e(old('role', $user->role ?? '') == '' ? 'selected' : ''); ?>>Selecciona un rol...</option>
            <option <?php echo e(old('role', $user->role ?? '') == 'Administrador' ? 'selected' : ''); ?>>Administrador</option>
            <option <?php echo e(old('role', $user->role ?? '') == 'Empleado' ? 'selected' : ''); ?>>Empleado</option>
            <option <?php echo e(old('role', $user->role ?? '') == 'Cliente' ? 'selected' : ''); ?>>Cliente</option>
        </select>
    </div>

    <div class="flex justify-end gap-4 pt-4">
        <a href="<?php echo e(route('users.index')); ?>"
            class="border border-gray-300 hover:bg-gray-50 px-5 py-2 rounded-lg text-sm">
            Cancelar
        </a>

        <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg text-sm">
            Guardar Usuario
        </button>
    </div>

</form><?php /**PATH C:\Users\YAHIA EL HAIDADI\Documents\practicas\Proyectos\APPWEB-LIBRERIA\resources\views\users\partials\form.blade.php ENDPATH**/ ?>