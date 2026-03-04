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
use Livewire\Volt\Volt;

// creamos una funcion rapida para asegurar que exista un tipo antes de cada prueba
function createTipo(string $nombre = 'Concierto'): TipoPartitura
{
    return TipoPartitura::firstOrCreate(['nombre' => $nombre]);
}

// test que debe permitir el login con las credenciales correctas
test('el login funciona', function () {
    $user = User::factory()->create();

    $component = Volt::test('pages.auth.login')
        ->set('form.email', $user->email)
        ->set('form.password', 'password');
    $component->call('login');

    $component
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticatedAs($user);
});

// verifica que el registro completo redirige al dashboard
test('el registro funciona', function () {
    $component = Volt::test('pages.auth.register')
        ->set('name', 'Checklist User')
        ->set('email', 'checklist@example.com')
        ->set('password', 'password')
        ->set('password_confirmation', 'password');

    $component->call('register');

    $component->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});

// test que comprueba el flujo de creación de partitura con el liveware
test('se puede crear una partitura', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $tipo = createTipo();
    $this->actingAs($user);

    $pdf = UploadedFile::fake()->create('obra.pdf', 512, 'application/pdf');

    Livewire::test(CreatePartitura::class)
        ->set('nombre', 'Suite en Re')
        ->set('compositor', 'Autor Desconocido')
        ->set('estante', 'E-01')
        ->set('tipo_partitura_id', $tipo->id)
        ->set('archivo_pdf', $pdf)
        ->call('save')
        ->assertRedirect(route('partituras.index'));

    $this->assertDatabaseHas('partituras', [
        'nombre' => 'Suite en Re',
        'compositor' => 'Autor Desconocido',
        'user_id' => $user->id,
        'tipo_partitura_id' => $tipo->id,
    ]);

    $partitura = Partitura::where('nombre', 'Suite en Re')->first();
    expect($partitura)->not->toBeNull();
    Storage::disk('public')->assertExists($partitura->archivo_pdf);
});

// test para asegurar que se puedan actualizar datos y pdf de una partitura
test('se puede editar una partitura', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $tipoOriginal = createTipo('Original');
    $tipoNuevo = createTipo('Revisada');
    $this->actingAs($user);

    $originalPath = 'partituras/original.pdf';
    Storage::disk('public')->put($originalPath, 'contenido');

    $partitura = Partitura::create([
        'nombre' => 'Obra Original',
        'compositor' => 'Autor Uno',
        'tipo_partitura_id' => $tipoOriginal->id,
        'estante' => 'A-1',
        'archivo_pdf' => $originalPath,
        'user_id' => $user->id,
    ]);

    $pdfNuevo = UploadedFile::fake()->create('actualizada.pdf', 700, 'application/pdf');

    Livewire::test(EditPartitura::class, ['partitura' => $partitura])
        ->set('nombre', 'Obra Revisada')
        ->set('compositor', 'Autora Dos')
        ->set('tipo_partitura_id', $tipoNuevo->id)
        ->set('estante', 'B-2')
        ->set('archivo_nuevo', $pdfNuevo)
        ->call('update')
        ->assertRedirect(route('partituras.index'));

    $partitura->refresh();

    expect($partitura->nombre)->toBe('Obra Revisada');
    expect($partitura->compositor)->toBe('Autora Dos');
    expect($partitura->tipo_partitura_id)->toBe($tipoNuevo->id);
    Storage::disk('public')->assertMissing($originalPath);
    Storage::disk('public')->assertExists($partitura->archivo_pdf);
});

// Valida la eliminación de una partitura y su archivo asociado
test('se puede eliminar una partitura', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $tipo = createTipo('Eliminar');
    $this->actingAs($user);

    $path = 'partituras/a_borrar.pdf';
    Storage::disk('public')->put($path, 'contenido');

    $partitura = Partitura::create([
        'nombre' => 'Obra Fugaz',
        'compositor' => 'Autor Temporal',
        'tipo_partitura_id' => $tipo->id,
        'estante' => 'C-3',
        'archivo_pdf' => $path,
        'user_id' => $user->id,
    ]);

    Livewire::test(Index::class)->call('delete', $partitura->id);

    $this->assertDatabaseMissing('partituras', ['id' => $partitura->id]);
    Storage::disk('public')->assertMissing($path);
});

// Confirma que un usuario elimina su cuenta desde el perfil
test('un usuario puede borrar su cuenta', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $component = Volt::test('profile.delete-user-form')
        ->set('password', 'password')
        ->call('deleteUser');

    $component
        ->assertHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});
