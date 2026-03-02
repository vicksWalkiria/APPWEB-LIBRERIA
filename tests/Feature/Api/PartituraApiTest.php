<?php

use App\Models\Partitura;
use App\Models\TipoPartitura;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    // Garantiza que cada prueba use un almacenamiento aislado.
    Storage::fake('public');
});

test('requiere autenticacion para listar partituras', function () {
    $this->getJson('/api/partituras')->assertUnauthorized();
});

test('lista solo las partituras del usuario autenticado', function () {
    $tipo = TipoPartitura::create(['nombre' => 'Concierto']);

    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $mine = Partitura::factory()->count(2)->create([
        'tipo_partitura_id' => $tipo->id,
        'user_id' => $user->id,
    ]);

    $other = Partitura::factory()->create([
        'tipo_partitura_id' => $tipo->id,
        'user_id' => $otherUser->id,
    ]);

    Sanctum::actingAs($user);

    $response = $this->getJson('/api/partituras');

    $response->assertOk();
    $response->assertJsonCount(2);
    $response->assertJsonFragment(['id' => $mine->first()->id]);
    $response->assertJsonMissing(['id' => $other->id]);
});

test('crea una partitura con archivo y asigna el tipo', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $payload = [
        'nombre' => 'Obra API',
        'compositor' => 'Autora API',
        'tipo_partitura' => 'Concierto',
        'estante' => 'A-1',
        'archivo_pdf' => UploadedFile::fake()->create('obra.pdf', 120, 'application/pdf'),
    ];

    $response = $this->post('/api/partituras', $payload, ['Accept' => 'application/json']);

    $response->assertCreated();
    $response->assertJsonFragment([
        'nombre' => 'Obra API',
        'compositor' => 'Autora API',
    ]);

    $partitura = Partitura::where('nombre', 'Obra API')->first();
    expect($partitura)->not->toBeNull();
    expect($partitura->user_id)->toBe($user->id);
    expect($partitura->tipo->nombre)->toBe('Concierto');

    Storage::disk('public')->assertExists($partitura->archivo_pdf);
});

test('muestra una partitura concreta', function () {
    $tipo = TipoPartitura::create(['nombre' => 'Concierto']);
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $partitura = Partitura::create([
        'nombre' => 'Suite en Re',
        'compositor' => 'Autor Desconocido',
        'tipo_partitura_id' => $tipo->id,
        'estante' => 'E-01',
        'archivo_pdf' => 'pdfs/obra.pdf',
        'user_id' => $user->id,
    ]);

    $response = $this->getJson('/api/partituras/' . $partitura->id);

    $response->assertOk();
    $response->assertJsonFragment([
        'id' => $partitura->id,
        'nombre' => 'Suite en Re',
    ]);
});

test('actualiza una partitura y reemplaza su pdf', function () {
    $tipo = TipoPartitura::create(['nombre' => 'Concierto']);
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $oldPath = Storage::disk('public')->putFile('pdfs', UploadedFile::fake()->create('viejo.pdf', 100, 'application/pdf'));

    $partitura = Partitura::create([
        'nombre' => 'Original',
        'compositor' => 'Autor Uno',
        'tipo_partitura_id' => $tipo->id,
        'estante' => 'B-1',
        'archivo_pdf' => $oldPath,
        'user_id' => $user->id,
    ]);

    $payload = [
        'nombre' => 'Actualizada',
        'compositor' => 'Autora Dos',
        'tipo_partitura' => 'Concierto',
        'estante' => 'C-2',
        'archivo_pdf' => UploadedFile::fake()->create('nuevo.pdf', 150, 'application/pdf'),
    ];

    $response = $this->put('/api/partituras/' . $partitura->id, $payload, ['Accept' => 'application/json']);

    $response->assertOk();

    $partitura->refresh();

    expect($partitura->nombre)->toBe('Actualizada');
    expect($partitura->compositor)->toBe('Autora Dos');
    expect($partitura->estante)->toBe('C-2');

    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($partitura->archivo_pdf);
});

test('elimina una partitura y su pdf asociado', function () {
    $tipo = TipoPartitura::create(['nombre' => 'Concierto']);
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $path = Storage::disk('public')->putFile('pdfs', UploadedFile::fake()->create('borrar.pdf', 80, 'application/pdf'));

    $partitura = Partitura::create([
        'nombre' => 'Para Borrar',
        'compositor' => 'Autor Temporal',
        'tipo_partitura_id' => $tipo->id,
        'estante' => 'D-3',
        'archivo_pdf' => $path,
        'user_id' => $user->id,
    ]);

    $response = $this->deleteJson('/api/partituras/' . $partitura->id);

    $response->assertNoContent();

    $this->assertDatabaseMissing('partituras', ['id' => $partitura->id]);
    Storage::disk('public')->assertMissing($path);
});
