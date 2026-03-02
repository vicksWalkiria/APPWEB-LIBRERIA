<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Lifehouse Biblioteca Musical') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">

<style>
    /* Estilo Personalizado SweetAlert2 para Notarium (Morado/Gris) */
    .coquette-modal {
        border-radius: 20px !important; /* Bordes redondeados profesionales */
        border: 1px solid rgba(167, 139, 250, 0.3) !important; /* Borde morado muy sutil */
        background-color: #1a1517 !important; /* Gris carbón profundo (como tu app) */
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5) !important; /* Sombra profunda */
        font-family: 'Poppins', sans-serif !important; /* Fuente para el cuerpo */
    }

    .coquette-title {
        font-family: 'Playfair Display', serif !important; /* Tipografía Serif Elegante */
        color: #f8bbd0 !important; /* Título en Rosa Pastel (para contraste suave) */
        font-weight: 700 !important;
        font-style: italic !important;
        font-size: 1.7rem !important;
        border-bottom: 1px solid rgba(248, 187, 208, 0.1) !important; /* Línea divisoria fina */
        padding-bottom: 15px !important;
    }

    /* Botón de Confirmar (Morado Vibrante - como tu app) */
    .coquette-confirm {
        background-color: #a78bfa !important; /* El morado exacto de tus botones */
        color: #1a1517 !important; /* Texto oscuro para contraste */
        padding: 12px 30px !important;
        border-radius: 50px !important; /* Botón píldora */
        margin: 10px !important;
        font-weight: 600 !important;
        border: none !important;
        cursor: pointer;
        transition: background 0.2s !important;
    }

    .coquette-confirm:hover {
        background-color: #9061f9 !important; /* Morado un poco más oscuro al hover */
    }

    /* Botón de Cancelar (Transparente con borde gris suave) */
    .coquette-cancel {
        background-color: transparent !important;
        color: #f5ecee !important; /* Texto blanco hueso */
        padding: 12px 30px !important;
        border: 1px solid rgba(245, 236, 238, 0.3) !important; /* Borde gris translúcido */
        border-radius: 50px !important;
        margin: 10px !important;
        cursor: pointer;
    }
</style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            <livewire:layout.navigation />

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-4 sm:py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>

                <script>
            const swalCoquette = Swal.mixin({
                customClass: {
                    popup: 'coquette-modal',
                    title: 'coquette-title',
                    confirmButton: 'coquette-confirm',
                    cancelButton: 'coquette-cancel'
                },
                buttonsStyling: false
            });

            window.confirmarAccion = function(titulo, mensaje, callback) {
                // Capturamos el nombre del usuario desde Laravel, o usamos 'Usuario' por defecto
                const nombreUsuario = "{{ Auth::check() ? Auth::user()->name : 'Usuario' }}";
                
                swalCoquette.fire({
                    title: titulo || `¿Estás seguro, ${nombreUsuario}?`,
                    text: mensaje || 'Esta acción no se puede deshacer.',
                    icon: 'warning',
                    iconColor: '#a78bfa', 
                    showCancelButton: true,
                    confirmButtonText: 'Aceptar',
                    cancelButtonText: 'Cancelar',
                    background: '#1a1517',
                    color: '#f5ecee'
                }).then((result) => {
                    if (result.isConfirmed && callback) {
                        callback();
                    }
                });
            }
        </script>
