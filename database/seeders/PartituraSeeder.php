<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Partitura;
use App\Models\User;

class PartituraSeeder extends Seeder
{
    public function run(): void
    {
        // Creamos un usuario de prueba si no hay ninguno
        $user = User::first() ?? User::factory()->create();

        // Metemos un par de partituras para probar la lógica
        Partitura::create([
            'titulo' => 'Claro de Luna',
            'autor' => 'Beethoven',
            'instrumento' => 'Piano',
            'ubicacion' => 'Estante A-1',
            'archivo_path' => 'partituras/beethoven.pdf',
            'user_id' => $user->id,
        ]);

        Partitura::create([
            'titulo' => 'Tocata y Fuga',
            'autor' => 'Bach',
            'instrumento' => 'Órgano',
            'ubicacion' => 'Estante 5',
            'archivo_path' => 'partituras/bach.pdf',
            'user_id' => $user->id,
        ]);
    }
}
