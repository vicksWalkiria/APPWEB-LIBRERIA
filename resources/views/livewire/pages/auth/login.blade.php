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
        // Force full page reload after login so shared UI (navigation) updates correctly.
        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: false);
    }
}; ?>

<div class="min-h-screen flex flex-col sm:justify-center items-center pt-4 sm:pt-0 bg-gray-100 dark:bg-gray-900 px-4">
    <div class="mb-6 sm:mb-8 flex flex-col items-center">
        <div class="w-16 sm:w-20 h-16 sm:h-20 bg-gradient-to-tr from-indigo-500 to-purple-600 rounded-2xl shadow-lg flex items-center justify-center mb-4 rotate-3">
            <svg class="w-10 sm:w-12 h-10 sm:h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
            </svg>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight text-center">
            Lifehouse <span class="text-indigo-500">Biblioteca Musical</span>
        </h1>
        <p class="text-gray-500 dark:text-gray-400 text-xs sm:text-sm italic text-center mt-2">Gestiona tus partituras con profesionalidad</p>
    </div>

    <div class="w-full sm:max-w-md mt-6 px-6 sm:px-8 py-8 sm:py-10 bg-white dark:bg-gray-800 shadow-2xl overflow-hidden rounded-2xl sm:rounded-3xl border border-gray-100 dark:border-gray-700">
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form wire:submit="login">
            <div>
                <x-input-label for="email" value="Correo electrónico" class="text-xs uppercase tracking-widest font-bold text-gray-500" />
                <x-text-input wire:model="form.email" id="email" class="block mt-1 w-full bg-gray-50 dark:bg-gray-900 border-none focus:ring-2 focus:ring-indigo-500 rounded-xl" type="email" name="email" required autofocus />
                <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
            </div>

            <div class="mt-6">
                <x-input-label for="password" value="Contraseña" class="text-xs uppercase tracking-widest font-bold text-gray-500" />
                <x-text-input wire:model="form.password" id="password" class="block mt-1 w-full bg-gray-50 dark:bg-gray-900 border-none focus:ring-2 focus:ring-indigo-500 rounded-xl" type="password" name="password" required />
                <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
            </div>

            <div class="mt-8">
                <x-primary-button class="w-full justify-center py-3 bg-indigo-600 hover:bg-indigo-700 text-sm font-bold rounded-xl transform transition hover:scale-[1.02]">
                    Iniciar sesión
                </x-primary-button>
            </div>
        </form>
    </div>
</div>