<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();
        $this->form->authenticate();
        Session::regenerate();
        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
    
    <div class="mb-8 flex flex-col items-center">
        <div class="w-20 h-20 bg-gradient-to-tr from-indigo-500 to-purple-600 rounded-2xl shadow-lg flex items-center justify-center mb-4 rotate-3">
            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
            </svg>
        </div>
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
            Music<span class="text-indigo-500">Archive</span>
        </h1>
        <p class="text-gray-500 dark:text-gray-400 text-sm">Gestiona tus partituras con elegancia</p>
    </div>

    <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white dark:bg-gray-800 shadow-2xl overflow-hidden sm:rounded-3xl border border-gray-100 dark:border-gray-700">
        
        <form wire:submit="login">
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-xs uppercase tracking-widest font-bold text-gray-500" />
                <x-text-input wire:model="form.email" id="email" class="block mt-1 w-full bg-gray-50 dark:bg-gray-900 border-none focus:ring-2 focus:ring-indigo-500 rounded-xl" type="email" name="email" required autofocus />
                <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
            </div>

            <div class="mt-6">
                <x-input-label for="password" :value="__('Contraseña')" class="text-xs uppercase tracking-widest font-bold text-gray-500" />
                <x-text-input wire:model="form.password" id="password" class="block mt-1 w-full bg-gray-50 dark:bg-gray-900 border-none focus:ring-2 focus:ring-indigo-500 rounded-xl" type="password" name="password" required />
                <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
            </div>

            <div class="block mt-6 flex items-center justify-between">
                <label for="remember" class="inline-flex items-center">
                    <input wire:model="form.remember" id="remember" type="checkbox" class="rounded-md dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500">
                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Recordarme') }}</span>
                </label>
            </div>

            <div class="mt-8">
                <x-primary-button class="w-full justify-center py-3 bg-indigo-600 hover:bg-indigo-700 text-sm font-bold rounded-xl transform transition hover:scale-[1.02]">
                    {{ __('Entrar al Dashboard') }}
                </x-primary-button>
            </div>
        </form>
    </div>
    
    <p class="mt-8 text-center text-xs text-gray-400 uppercase tracking-[0.2em]">
        &copy; 2026 Sistema de Archivo Musical
    </p>
</div>