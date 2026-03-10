<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Librería digital de partituras musicales">
    <title><?php echo $__env->yieldContent('title', 'Librería Musical'); ?></title>

    <link rel="icon" href="/favicon.ico" type="image/x-icon">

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

            window.theme = {
                key: 'theme',
                get() {
                    return localStorage.getItem(this.key);
                },
                set(value) {
                    localStorage.setItem(this.key, value);
                    document.documentElement.classList.toggle('dark', value === 'dark');
                },
                init() {
                    const stored = this.get();
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    const value = stored === 'dark' || (!stored && prefersDark) ? 'dark' : 'light';
                    this.set(value);
                },
            };

            window.theme.init();

            window.addEventListener('storage', (event) => {
                if (event.key === window.theme.key) {
                    window.theme.init();
                }
            });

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

                window.theme.init();

                if (window.Livewire) {
                    window.Livewire.navigating = false;
                }
            });
        </script>
    </body>
</html>
<?php /**PATH C:\Users\marco\Desktop\walkiriaapps\Libreria\APPWEB-LIBRERIA\resources\views/layouts/app.blade.php ENDPATH**/ ?>