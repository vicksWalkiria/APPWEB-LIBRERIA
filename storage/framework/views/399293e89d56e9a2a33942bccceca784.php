<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Librería digital de partituras musicales">
    <title><?php echo $__env->yieldContent('title', 'Librería Musical'); ?></title>

    <link rel="icon" href="/favicon.ico" type="image/x-icon">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>

<body class="min-h-screen bg-gradient-to-br from-gray-50 via-indigo-50 to-purple-50 font-sans antialiased text-gray-800">

    <header class="bg-white shadow-sm">
        <?php echo $__env->make('livewire.layout.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8">
        <?php echo e($slot ?? ''); ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="bg-white border-t mt-10">
        <div class="max-w-7xl mx-auto px-6 py-6 text-center text-gray-600 text-sm">
            © <?php echo e(date('Y')); ?> Librería Musical
        </div>
    </footer>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>


    <!-- Alpine JS -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
<?php /**PATH C:\Users\YAHIA EL HAIDADI\Documents\practicas\Proyectos\APPWEB-LIBRERIA\resources\views/layouts/app.blade.php ENDPATH**/ ?>