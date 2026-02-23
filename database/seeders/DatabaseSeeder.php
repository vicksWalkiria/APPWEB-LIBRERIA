<?php

namespace Database\Seeders;

use App\Models\TipoPartitura;
use App\Models\Partitura;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario de prueba
        $user = User::firstOrCreate(
            ['email' => 'marcos@example.com'],
            [
                'name' => 'Marcos',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Creamos los tipos de partitura
        $tiposNombres = [
            'Concierto',
            'Sonata',
            'Viola y piano',
            'Estudios',
            'Técnica',
            'Iniciación',
        ];

        foreach ($tiposNombres as $nombre) {
            TipoPartitura::firstOrCreate(['nombre' => $nombre]);
        }

        // Partituras de ejemplo
        $tipoSonata = TipoPartitura::where('nombre', 'Sonata')->first();
        $tipoConcierto = TipoPartitura::where('nombre', 'Concierto')->first();

        Partitura::create([
            'nombre' => 'Claro de Luna',
            'compositor' => 'Beethoven',
            'tipo_partitura_id' => $tipoSonata->id,
            'estante_o_caja' => 'Estante A-1',
            'archivo_pdf' => 'partituras/beethoven.pdf',
            'user_id' => $user->id,
        ]);

        Partitura::create([
            'nombre' => 'Concierto para Viola',
            'compositor' => 'Hoffmeister',
            'tipo_partitura_id' => $tipoConcierto->id,
            'estante_o_caja' => 'Caja 5',
            'archivo_pdf' => 'partituras/hoffmeister.pdf',
            'user_id' => $user->id,
        ]);
    }
}
