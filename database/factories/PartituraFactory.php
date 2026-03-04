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
        // Usa ids cacheados para evitar miles de consultas al generar grandes volúmenes
        static $tipoId;
        static $userId;

        $tipoId ??= \App\Models\TipoPartitura::query()->value('id')
            ?? \App\Models\TipoPartitura::factory()->create()->id;

        $userId ??= \App\Models\User::query()->value('id')
            ?? \App\Models\User::factory()->create()->id;

        return [
            'nombre' => fake()->sentence(3),
            'compositor' => fake()->name(),
            'tipo_partitura_id' => $tipoId,
            'estante' => 'Estante ' . fake()->bothify('#-??'),
            'archivo_pdf' => 'partituras/ejemplo.pdf',
            'user_id' => $userId,
        ];
    }
}
