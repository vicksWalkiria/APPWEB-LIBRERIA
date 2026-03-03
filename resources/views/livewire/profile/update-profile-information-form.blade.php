<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component
{
    public string $name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function sendVerification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section>
    <header>
        <h2 class="text-base sm:text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Información del Perfil') }}
        </h2>

        <p class="mt-1 text-xs sm:text-sm text-gray-600 dark:text-gray-400">
            {{ __("Actualiza la información de tu perfil y dirección de correo electrónico.") }}
        </p>
    </header>

    <form wire:submit="updateProfileInformation" class="mt-4 sm:mt-6 space-y-4 sm:space-y-6">
        <div>
            <x-input-label for="name" :value="__('Nombre')" class="text-xs sm:text-sm font-bold text-gray-500 uppercase" />
            <x-text-input wire:model="name" id="name" name="name" type="text" class="mt-1 block w-full bg-gray-50 dark:bg-gray-900 border-none rounded-lg sm:rounded-xl py-2 sm:py-3 text-sm sm:text-base" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Correo Electrónico')" class="text-xs sm:text-sm font-bold text-gray-500 uppercase" />
            <x-text-input wire:model="email" id="email" name="email" type="email" class="mt-1 block w-full bg-gray-50 dark:bg-gray-900 border-none rounded-lg sm:rounded-xl py-2 sm:py-3 text-sm sm:text-base" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <div>
                    <p class="text-xs sm:text-sm mt-2 text-gray-800 dark:text-gray-200">
                        {{ __('Tu dirección de correo no ha sido verificada.') }}

                        <button wire:click.prevent="sendVerification" class="underline text-xs sm:text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                            {{ __('Haz clic aquí para reenviar el correo de verificación.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-xs sm:text-sm text-green-600 dark:text-green-400">
                            {{ __('Un nuevo enlace de verificación ha sido enviado a tu dirección de correo.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-3 sm:gap-4 pt-2 sm:pt-4">
            <x-primary-button class="w-full sm:w-auto text-center">{{ __('Guardar Cambios') }}</x-primary-button>

            <x-action-message class="me-3 text-xs sm:text-sm" on="profile-updated">
                {{ __('Cambios guardados.') }}
            </x-action-message>
        </div>
    </form>
</section>
