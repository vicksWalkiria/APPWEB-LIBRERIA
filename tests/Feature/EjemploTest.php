<?php

use App\Models\User;

it('redirige al login desde la raíz', function () {
    $response = $this->get('/');

    // El test ahora espera lo que realmente hace tu web: redirigir
    $response->assertStatus(302);
    $response->assertRedirect('/login');
});
