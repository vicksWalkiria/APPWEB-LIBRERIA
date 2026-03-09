<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Partitura;
use App\Models\User;
use App\Models\TipoPartitura;

class PartituraSeeder extends Seeder
{
    public function run(): void
    {

        $user = User::first() ?? User::factory()->create();


        $tipoId = TipoPartitura::first()?->id ?? 1;


        Partitura::create([
            'nombre'            => 'Claro de Luna',
            'compositor'        => 'Beethoven',
            'estante'           => 'Estante A-1',
            'archivo_pdf'       => 'partituras/beethoven.pdf',
            'tipo_partitura_id' => $tipoId,
            'user_id'           => $user->id,
        ]);

        Partitura::create([
            'nombre'            => 'Tocata y Fuga',
            'compositor'        => 'Bach',
            'estante'           => 'Estante 5',
            'archivo_pdf'       => 'partituras/bach.pdf',
            'tipo_partitura_id' => $tipoId,
            'user_id'           => $user->id,
        ]);
    }
}
