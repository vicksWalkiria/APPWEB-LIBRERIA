<?php

namespace Database\Seeders;

use App\Models\TipoPartitura;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;


    // esta funcion se encarga de llenar la base de datos con los tipos
    //  de partituras que han sido definidos, y también crea un usuario de prueba 
    // para poder facilitar el desarrollo y las pruebas de la aplicación
    public function run(): void
    {
        $tipos = [
            'Concierto',
            'Sonata',
            'Viola y piano',
            'Estudios',
            'Técnica',
            'Iniciación',
        ];

        foreach ($tipos as $tipo) {
            TipoPartitura::firstOrCreate(['nombre' => $tipo]);
        }


        // crea un usuario de prueba con un correo electrónico y 
        // una contraseña predefinidos(esto es útil para el desarrollo y las pruebas 
        // en la aplicación)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
