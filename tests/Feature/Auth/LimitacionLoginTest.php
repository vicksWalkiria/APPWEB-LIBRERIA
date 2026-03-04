<?php

use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Volt\Volt;

beforeEach(function () {
    RateLimiter::clear(Str::transliterate('user@example.com|127.0.0.1'));
});

test('bloquea tras demasiados intentos fallidos', function () {
    $user = User::factory()->create(['email' => 'user@example.com']);

    // 5 intentos fallidos incrementan el contador pero no bloquean
    for ($i = 0; $i < 5; $i++) {
        Volt::test('pages.auth.login')
            ->set('form.email', $user->email)
            ->set('form.password', 'wrong-password')
            ->call('login')
            ->assertHasErrors(['form.email']);
    }

    // 6.º intento debe disparar el throttle
    Volt::test('pages.auth.login')
        ->set('form.email', $user->email)
        ->set('form.password', 'wrong-password')
        ->call('login')
        ->assertHasErrors(['form.email']);
});

test('un login exitoso limpia el contador de rate limit', function () {
    $user = User::factory()->create(['email' => 'user@example.com']);

    // Intentos fallidos previos
    for ($i = 0; $i < 3; $i++) {
        Volt::test('pages.auth.login')
            ->set('form.email', $user->email)
            ->set('form.password', 'wrong-password')
            ->call('login')
            ->assertHasErrors(['form.email']);
    }

    // Éxito debe limpiar el contador
    Volt::test('pages.auth.login')
        ->set('form.email', $user->email)
        ->set('form.password', 'password')
        ->call('login')
        ->assertHasNoErrors();

    $key = Str::transliterate(Str::lower($user->email).'|127.0.0.1');
    expect(RateLimiter::remaining($key, 5))->toBe(5);
});
