<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mi Biblioteca de Partituras') }}
        </h2>
    </x-slot>

    <livewire:partituras.index />
</x-app-layout>
