<?php

use App\Models\User;

// Login exitoso devuelve token y usuario
test('login api devuelve token', function () {
    $user = User::factory()->create();

    $response = $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'password',
        'device_name' => 'postman',
    ]);

    $response
        ->assertOk()
        ->assertJsonStructure([
            'token',
            'user' => ['id', 'name', 'email'],
        ]);

    $this->assertDatabaseCount('personal_access_tokens', 1);
});

// Login falla con credenciales incorrectas
test('login api falla con password incorrecto', function () {
    $user = User::factory()->create();

    $response = $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
        'device_name' => 'postman',
    ]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors('email');
    $this->assertDatabaseCount('personal_access_tokens', 0);
});

// Logout revoca el token actual
test('logout api revoca el token', function () {
    $user = User::factory()->create();
    $token = $user->createToken('postman');
    $plainTextToken = $token->plainTextToken;
    $tokenId = $token->accessToken->id;

    $response = $this->postJson('/api/logout', [], [
        'Authorization' => 'Bearer ' . $plainTextToken,
    ]);

    $response->assertOk();
    $response->assertJson(['message' => 'Sesión cerrada correctamente']);

    $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);
});

// /api/user requiere autenticacion
test('api user requiere autenticacion', function () {
    $this->getJson('/api/user')->assertStatus(401);
});

// /api/user devuelve el usuario autenticado
test('api user devuelve el usuario autenticado', function () {
    $user = User::factory()->create();

    $this->actingAs($user, 'sanctum')
        ->getJson('/api/user')
        ->assertOk()
        ->assertJson([
            'id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
        ]);
});
