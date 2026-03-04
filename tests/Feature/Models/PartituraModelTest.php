<?php

use App\Models\Partitura;
use App\Models\TipoPartitura;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

test('archivo_pdf_url devuelve null si no hay archivo', function () {
    $tipo = TipoPartitura::create(['nombre' => 'Concierto']);
    $user = User::factory()->create();

    $partitura = Partitura::create([
        'nombre' => 'Sin archivo',
        'compositor' => 'Autor',
        'tipo_partitura_id' => $tipo->id,
        'estante' => 'A-1',
        'archivo_pdf' => null,
        'user_id' => $user->id,
    ]);

    expect($partitura->archivo_pdf_url)->toBeNull();
});

test('archivo_pdf_url expone la url publica del pdf', function () {
    $tipo = TipoPartitura::create(['nombre' => 'Concierto']);
    $user = User::factory()->create();

    $path = 'pdfs/obra.pdf';
    Storage::disk('public')->put($path, 'contenido');

    $partitura = Partitura::create([
        'nombre' => 'Con archivo',
        'compositor' => 'Autora',
        'tipo_partitura_id' => $tipo->id,
        'estante' => 'B-2',
        'archivo_pdf' => $path,
        'user_id' => $user->id,
    ]);

    expect($partitura->archivo_pdf_url)->toBe(Storage::disk('public')->url($path));
});
