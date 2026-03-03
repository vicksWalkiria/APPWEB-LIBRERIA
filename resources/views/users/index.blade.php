@extends('layouts.app')

@section('content')

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- HEADER -->
    <header class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Gestión de Usuarios
            </h1>

            <p class="text-gray-500 mt-2 text-sm">
                Panel de administración para visualizar, buscar y gestionar usuarios del sistema.
            </p>
        </div>

        <div class="flex gap-3">

            <button
                type="button"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium shadow-sm transition focus:ring-2 focus:ring-indigo-500"
            >
                + Nuevo Usuario
            </button>

            <button
                type="button"
                class="border border-gray-300 hover:bg-gray-50 text-gray-700 px-5 py-2.5 rounded-lg text-sm font-medium transition"
            >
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

                <input
                    type="text"
                    placeholder="Nombre o email..."
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Rol
                </label>

                <select
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                >
                    <option>Todos</option>
                    <option>Administrador</option>
                    <option>Empleado</option>
                    <option>Cliente</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Estado
                </label>

                <select
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                >
                    <option>Todos</option>
                    <option>Activo</option>
                    <option>Inactivo</option>
                </select>
            </div>

        </div>

    </section>

    <!-- TABLA -->
    <section class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="overflow-x-auto">

            <table class="min-w-full text-sm text-gray-700">

                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">

                    <tr>
                        <th scope="col" class="px-6 py-4 text-left">Usuario</th>
                        <th scope="col" class="px-6 py-4 text-left">Email</th>
                        <th scope="col" class="px-6 py-4 text-left">Rol</th>
                        <th scope="col" class="px-6 py-4 text-left">Estado</th>
                        <th scope="col" class="px-6 py-4 text-center">Acciones</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    <!-- Usuario 1 -->
                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-6 py-4 flex items-center gap-3">

                            <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-semibold">
                                JD
                            </div>

                            <span class="font-medium text-gray-800">
                                Juan Díaz
                            </span>

                        </td>

                        <td class="px-6 py-4">
                            juan@email.com
                        </td>

                        <td class="px-6 py-4">
                            Administrador
                        </td>

                        <td class="px-6 py-4">

                            <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">
                                Activo
                            </span>

                        </td>

                        <td class="px-6 py-4 text-center space-x-4">

                            <button class="text-indigo-600 hover:text-indigo-800 font-medium">
                                Editar
                            </button>

                            <button class="text-red-600 hover:text-red-800 font-medium">
                                Eliminar
                            </button>

                        </td>

                    </tr>

                    <!-- Usuario 2 -->
                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-6 py-4 flex items-center gap-3">

                            <div class="w-9 h-9 rounded-full bg-gray-200 flex items-center justify-center text-gray-700 font-semibold">
                                ML
                            </div>

                            <span class="font-medium text-gray-800">
                                María López
                            </span>

                        </td>

                        <td class="px-6 py-4">
                            maria@email.com
                        </td>

                        <td class="px-6 py-4">
                            Cliente
                        </td>

                        <td class="px-6 py-4">

                            <span class="px-3 py-1 text-xs font-medium bg-red-100 text-red-600 rounded-full">
                                Inactivo
                            </span>

                        </td>

                        <td class="px-6 py-4 text-center space-x-4">

                            <button class="text-indigo-600 hover:text-indigo-800 font-medium">
                                Editar
                            </button>

                            <button class="text-red-600 hover:text-red-800 font-medium">
                                Eliminar
                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

        <!-- PAGINACIÓN VISUAL -->
        <div class="flex items-center justify-between px-6 py-4 border-t border-gray-100">

            <span class="text-sm text-gray-500">
                Mostrando 1-10 de 50 usuarios
            </span>

            <div class="flex gap-2">

                <button class="px-3 py-1 border rounded text-sm hover:bg-gray-50">
                    Anterior
                </button>

                <button class="px-3 py-1 bg-indigo-600 text-white rounded text-sm">
                    1
                </button>

                <button class="px-3 py-1 border rounded text-sm hover:bg-gray-50">
                    2
                </button>

                <button class="px-3 py-1 border rounded text-sm hover:bg-gray-50">
                    3
                </button>

                <button class="px-3 py-1 border rounded text-sm hover:bg-gray-50">
                    Siguiente
                </button>

            </div>

        </div>

    </section>

</main>

@endsection