<?php

use App\Livewire\Partituras\CreatePartitura;
use App\Livewire\Partituras\EditPartitura;
use App\Livewire\Partituras\Index;
use App\Models\Partitura;
use App\Models\TipoPartitura;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

function tipo(string $nombre = 'Concierto'): TipoPartitura
{
    return TipoPartitura::firstOrCreate(['nombre' => $nombre]);
}

test('index valida campos requeridos al crear', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(Index::class)
        ->call('guardar')
        ->assertHasErrors(['nombre', 'compositor', 'tipo_partitura_id', 'archivo_pdf']);
});

test('index crea una partitura con pdf y limpia estado', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $tipo = tipo();
    $pdf = UploadedFile::fake()->create('obra.pdf', 300, 'application/pdf');

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->set('nombre', 'Suite en Re')
        ->set('compositor', 'Autor Desconocido')
        ->set('estante', 'E-01')
        ->set('tipo_partitura_id', $tipo->id)
        ->set('archivo_pdf', $pdf)
        ->call('guardar')
        ->assertHasNoErrors()
        ->assertSet('showingModal', false)
        ->assertSet('nombre', null);

    $this->assertDatabaseHas('partituras', [
        'nombre' => 'Suite en Re',
        'compositor' => 'Autor Desconocido',
        'user_id' => $user->id,
        'tipo_partitura_id' => $tipo->id,
    ]);

    $partitura = Partitura::where('nombre', 'Suite en Re')->first();
    Storage::disk('public')->assertExists($partitura->archivo_pdf);
});

test('index filtra por texto y tipo', function () {
    $user = User::factory()->create();
    $otro = User::factory()->create();
    $tipoSuite = tipo('Suite');
    $tipoSonata = tipo('Sonata');

    Partitura::factory()->create([
        'nombre' => 'Suite en Do',
        'compositor' => 'Bach',
        'estante' => 'A-1',
        'tipo_partitura_id' => $tipoSuite->id,
        'user_id' => $user->id,
    ]);

    Partitura::factory()->create([
        'nombre' => 'Sonata en Fa',
        'compositor' => 'Mozart',
        'estante' => 'B-2',
        'tipo_partitura_id' => $tipoSonata->id,
        'user_id' => $user->id,
    ]);

    Partitura::factory()->create([ // no debería aparecer
        'nombre' => 'Suite ajena',
        'compositor' => 'Otro',
        'estante' => 'Z-9',
        'tipo_partitura_id' => $tipoSuite->id,
        'user_id' => $otro->id,
    ]);

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->set('search', 'Suite')
        ->set('filtroTipo', 'Suite')
        ->call('render')
        ->assertViewHas('partituras', function ($partituras) {
            return $partituras->count() === 1
                && $partituras->first()->nombre === 'Suite en Do';
        });
});

test('index elimina la partitura del usuario y su pdf', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $tipo = tipo();
    $path = Storage::disk('public')->putFile('pdfs', UploadedFile::fake()->create('borrar.pdf', 120, 'application/pdf'));

    $partitura = Partitura::create([
        'nombre' => 'Para borrar',
        'compositor' => 'Temporal',
        'tipo_partitura_id' => $tipo->id,
        'estante' => 'C-3',
        'archivo_pdf' => $path,
        'user_id' => $user->id,
    ]);

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->set('partituraToDelete', $partitura->id)
        ->call('deletePartitura')
        ->assertSet('confirmingDelete', false);

    $this->assertDatabaseMissing('partituras', ['id' => $partitura->id]);
    Storage::disk('public')->assertMissing($path);
});

test('create component valida campos obligatorios', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(CreatePartitura::class)
        ->call('save')
        ->assertHasErrors(['nombre', 'compositor', 'tipo_partitura_id', 'archivo']);
});

test('create component guarda partitura y sube pdf', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $this->actingAs($user);
    $tipo = tipo('Sonata');
    $pdf = UploadedFile::fake()->create('archivo.pdf', 512, 'application/pdf');

    Livewire::test(CreatePartitura::class)
        ->set('nombre', 'Nueva Obra')
        ->set('compositor', 'Autora')
        ->set('tipo_partitura_id', $tipo->id)
        ->set('estante', 'D-4')
        ->set('archivo', $pdf)
        ->call('save')
        ->assertRedirect(route('partituras.index'));

    $partitura = Partitura::where('nombre', 'Nueva Obra')->first();
    $this->assertNotNull($partitura);
    Storage::disk('public')->assertExists($partitura->archivo_pdf);
});

test('edit component actualiza sin reemplazar pdf si no se envia uno nuevo', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $tipo = tipo();
    $oldPath = Storage::disk('public')->putFile('pdfs', UploadedFile::fake()->create('viejo.pdf', 100, 'application/pdf'));

    $partitura = Partitura::create([
        'nombre' => 'Original',
        'compositor' => 'Autor Uno',
        'tipo_partitura_id' => $tipo->id,
        'estante' => 'E-1',
        'archivo_pdf' => $oldPath,
        'user_id' => $user->id,
    ]);

    $this->actingAs($user);

    Livewire::test(EditPartitura::class, ['partitura' => $partitura])
        ->set('nombre', 'Revisada')
        ->set('compositor', 'Autora Dos')
        ->call('update')
        ->assertRedirect(route('partituras.index'));

    $partitura->refresh();
    expect($partitura->archivo_pdf)->toBe($oldPath);
    Storage::disk('public')->assertExists($oldPath);
});

test('edit component reemplaza el pdf y borra el anterior', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $tipo = tipo('Técnica');
    $oldPath = Storage::disk('public')->putFile('pdfs', UploadedFile::fake()->create('anterior.pdf', 100, 'application/pdf'));

    $partitura = Partitura::create([
        'nombre' => 'Conserva',
        'compositor' => 'Autor Uno',
        'tipo_partitura_id' => $tipo->id,
        'estante' => 'F-2',
        'archivo_pdf' => $oldPath,
        'user_id' => $user->id,
    ]);

    $nuevoPdf = UploadedFile::fake()->create('nuevo.pdf', 200, 'application/pdf');

    $this->actingAs($user);

    Livewire::test(EditPartitura::class, ['partitura' => $partitura])
        ->set('archivo_nuevo', $nuevoPdf)
        ->call('update')
        ->assertRedirect(route('partituras.index'));

    $partitura->refresh();
    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($partitura->archivo_pdf);
});

test('solo el propietario puede acceder a la edicion de su partitura', function () {
    $owner = User::factory()->create();
    $intruso = User::factory()->create();
    $tipo = tipo();

    $partitura = Partitura::create([
        'nombre' => 'Privada',
        'compositor' => 'Autora',
        'tipo_partitura_id' => $tipo->id,
        'estante' => 'P-1',
        'archivo_pdf' => 'pdfs/privada.pdf',
        'user_id' => $owner->id,
    ]);

    $this->actingAs($intruso)
        ->get(route('partituras.edit', $partitura))
        ->assertForbidden();
});
