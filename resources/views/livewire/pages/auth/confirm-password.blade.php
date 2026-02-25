<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $password = '';

    public function confirmPassword(): void
    {
        $this->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('web')->validate([
            'email' => Auth::user()->email,
            'password' => $this->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        session(['auth.password_confirmed_at' => time()]);

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
    
    <div class="mb-8 flex flex-col items-center">
        <div class="w-16 h-16 bg-gradient-to-tr from-indigo-500 to-purple-600 rounded-2xl shadow-lg flex items-center justify-center mb-4 rotate-3">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
        </div>
        <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white tracking-tight">
            Área <span class="text-indigo-500">Segura</span>
        </h1>
    </div>

    <div class="w-full sm:max-w-md px-8 py-10 bg-white dark:bg-gray-800 shadow-2xl overflow-hidden sm:rounded-3xl border border-gray-100 dark:border-gray-700">
        
        <div class="mb-6 text-sm text-gray-500 dark:text-gray-400 text-center">
            {{ __('Esta es una zona segura. Por favor, confirma tu contraseña para continuar.') }}
        </div>

        <form wire:submit="confirmPassword">
            <div>
                <x-input-label for="password" :value="__('Contraseña')" class="text-xs uppercase tracking-widest font-bold text-gray-500" />

                <x-text-input wire:model="password"
                            id="password"
                            class="block mt-1 w-full bg-gray-50 dark:bg-gray-900 border-none focus:ring-2 focus:ring-indigo-500 rounded-xl"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="mt-8">
                <x-primary-button class="w-full justify-center py-3 bg-indigo-600 hover:bg-indigo-700 text-sm font-bold rounded-xl transform transition hover:scale-[1.02] active:scale-[0.98]">
                    {{ __('Confirmar Acceso') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</div>
