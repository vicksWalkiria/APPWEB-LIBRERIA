<?php

namespace Database\Seeders;

use App\Models\Partitura;
use App\Models\TipoPartitura;
use App\Models\User;
use Illuminate\Database\Seeder;

class PartituraCargaSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create();
        $tipo = TipoPartitura::firstOrCreate(['nombre' => 'Carga']);

        Partitura::factory()
            ->count(1000) 
            ->create([
                'user_id' => $user->id,
                'tipo_partitura_id' => $tipo->id,
            ]);
    }
}
