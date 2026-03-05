<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

        <script>
            (function() {
                const root = document.documentElement;
                const savedTheme = localStorage.getItem('theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                    root.classList.add('dark');
                } else {
                    root.classList.remove('dark');
                }
            })();
        </script>
    </head>
    <body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">
        <div class="min-h-screen">
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('layout.navigation', []);

$key = null;

$key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1660422220-0', null);

$__html = app('livewire')->mount($__name, $__params, $key);

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($header)): ?>
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <?php echo e($header); ?>

                    </div>
                </header>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <main>
                <?php echo e($slot); ?>

            </main>
        </div>

        <script>
            document.addEventListener('livewire:navigating', () => {
                // Limpieza antes de salir de la página
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open', 'overflow-hidden');
                document.body.style.overflow = 'auto';
            });

            document.addEventListener('livewire:navigated', () => {
                // Acción al llegar a la nueva página
                window.scrollTo(0, 0);
                document.body.style.overflow = 'auto';
                document.body.classList.remove('modal-open', 'overflow-hidden');
            });

            document.addEventListener('livewire:navigated', () => {
        window.Livewire.navigating = false;
    });
        </script>
        
        <script>
    document.addEventListener('livewire:navigated', () => {
        const contenido = document.getElementById('mi-biblioteca-contenido');
        const contenedorRaiz = document.getElementById('contenedor-raiz-livewire');

        // El apaño: si el contenido se ha salido de su sitio, lo metemos a la fuerza
        if (contenido && contenedorRaiz && !contenedorRaiz.contains(contenido)) {
            // Buscamos el contenedor de ancho máximo para que mantenga el diseño
            const wrapper = contenedorRaiz.querySelector('.max-w-7xl');
            if (wrapper) {
                wrapper.appendChild(contenido);
                console.log('Reparación visual aplicada: Div devuelto a su sitio.');
            }
        }
    });
</script>
    </body>
</html>
<?php /**PATH C:\Users\marco\Desktop\walkiriaapps\Libreria\APPWEB-LIBRERIA\resources\views/layouts/app.blade.php ENDPATH**/ ?>