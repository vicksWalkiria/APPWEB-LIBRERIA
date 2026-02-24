<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Partitura>
 */
class PartituraFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
    'nombre' => fake()->sentence(3),
    'compositor' => fake()->name(),
    'tipo_partitura_id' => \App\Models\TipoPartitura::pluck('id')->random(),
    'estante_o_caja' => 'Estante ' . fake()->bothify('#-??'),
    'archivo_pdf' => 'partituras/ejemplo.pdf', // Un string de prueba
    'user_id' => \App\Models\User::first()->id ?? \App\Models\User::factory(),
];
    }
}
