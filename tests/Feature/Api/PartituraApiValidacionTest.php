<?php

use App\Models\Partitura;
use App\Models\TipoPartitura;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    Storage::fake('public');
});

test('requiere autenticacion para crear partituras', function () {
    $response = $this->postJson('/api/partituras', []);

    $response->assertUnauthorized();
});

test('rechaza un tipo de partitura fuera del catalogo', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $payload = [
        'nombre' => 'Obra invalida',
        'compositor' => 'Autora',
        'tipo_partitura' => 'Jazz Libre',
        'estante' => 'X-1',
        'archivo_pdf' => UploadedFile::fake()->create('obra.pdf', 100, 'application/pdf'),
    ];

    $this->postJson('/api/partituras', $payload)
        ->assertStatus(422)
        ->assertJsonValidationErrors('tipo_partitura');
});

test('rechaza archivos que no sean pdf o excedan el limite', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $payload = [
        'nombre' => 'Obra',
        'compositor' => 'Autor',
        'tipo_partitura' => 'Concierto',
        'estante' => 'A-1',
        'archivo_pdf' => UploadedFile::fake()->create('obra.txt', 10, 'text/plain'),
    ];

    $this->postJson('/api/partituras', $payload)
        ->assertStatus(422)
        ->assertJsonValidationErrors('archivo_pdf');

    $payload['archivo_pdf'] = UploadedFile::fake()->create('grande.pdf', 25000, 'application/pdf');

    $this->postJson('/api/partituras', $payload)
        ->assertStatus(422)
        ->assertJsonValidationErrors('archivo_pdf');
});

test('actualizar sin pdf mantiene el archivo anterior', function () {
    $tipo = TipoPartitura::create(['nombre' => 'Concierto']);
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $oldPath = Storage::disk('public')->putFile('pdfs', UploadedFile::fake()->create('viejo.pdf', 80, 'application/pdf'));

    $partitura = Partitura::create([
        'nombre' => 'Original',
        'compositor' => 'Autor Uno',
        'tipo_partitura_id' => $tipo->id,
        'estante' => 'B-1',
        'archivo_pdf' => $oldPath,
        'user_id' => $user->id,
    ]);

    $this->putJson('/api/partituras/'.$partitura->id, [
        'nombre' => 'Revisada',
        'compositor' => 'Autor Uno',
        'tipo_partitura' => 'Concierto',
        'estante' => 'B-2',
    ])->assertOk();

    $partitura->refresh();
    expect($partitura->archivo_pdf)->toBe($oldPath);
    Storage::disk('public')->assertExists($oldPath);
});

test('actualizar con nuevo pdf reemplaza y borra el anterior', function () {
    $tipo = TipoPartitura::create(['nombre' => 'Concierto']);
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $oldPath = Storage::disk('public')->putFile('pdfs', UploadedFile::fake()->create('viejo.pdf', 80, 'application/pdf'));

    $partitura = Partitura::create([
        'nombre' => 'Original',
        'compositor' => 'Autor Uno',
        'tipo_partitura_id' => $tipo->id,
        'estante' => 'B-1',
        'archivo_pdf' => $oldPath,
        'user_id' => $user->id,
    ]);

    $nuevoPdf = UploadedFile::fake()->create('nuevo.pdf', 150, 'application/pdf');

    $this->putJson('/api/partituras/'.$partitura->id, [
        'nombre' => 'Revisada',
        'compositor' => 'Autor Uno',
        'tipo_partitura' => 'Concierto',
        'estante' => 'B-2',
        'archivo_pdf' => $nuevoPdf,
    ])->assertOk();

    $partitura->refresh();
    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($partitura->archivo_pdf);
});

test('rechaza actualizar con un tipo de partitura invalido', function () {
    $tipo = TipoPartitura::create(['nombre' => 'Concierto']);
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $partitura = Partitura::create([
        'nombre' => 'Obra',
        'compositor' => 'Autor',
        'tipo_partitura_id' => $tipo->id,
        'estante' => 'C-1',
        'archivo_pdf' => 'pdfs/obra.pdf',
        'user_id' => $user->id,
    ]);

    $this->putJson('/api/partituras/'.$partitura->id, [
        'nombre' => 'Obra',
        'compositor' => 'Autor',
        'tipo_partitura' => 'Tipo Desconocido',
        'estante' => 'C-2',
    ])->assertStatus(422)
      ->assertJsonValidationErrors('tipo_partitura');
});
