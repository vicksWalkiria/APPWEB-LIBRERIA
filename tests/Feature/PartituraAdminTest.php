<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Partitura;
use App\Models\TipoPartitura;
use Livewire\Livewire;
use App\Livewire\Partituras\EditPartitura;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PartituraAdminTest extends TestCase
{
    use RefreshDatabase; // Esto limpia la base de datos después de cada test

    public function test_admin_puede_editar_partitura_de_otro_usuario()
    {
        // Preparación
        $tipo = TipoPartitura::create(['nombre' => 'Concierto']);
        $admin = User::factory()->create(['is_admin' => true]);
        $usuario = User::factory()->create(['is_admin' => false]);
        $partitura = Partitura::factory()->create([
            'user_id' => $usuario->id,
            'tipo_partitura_id' => $tipo->id
        ]);

        $this->actingAs($admin);

        // Acción y Verificación
        Livewire::test(EditPartitura::class, ['partitura' => $partitura])
            ->set('nombre', 'Nombre Editado por Admin')
            ->set('compositor', 'Bach')
            ->set('tipo_partitura_id', $tipo->id)
            ->call('update')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('partituras', [
            'id' => $partitura->id,
            'nombre' => 'Nombre Editado por Admin'
        ]);
    }

    public function test_usuario_normal_no_puede_editar_partitura_ajena()
    {
        $tipo = \App\Models\TipoPartitura::create(['nombre' => 'Concierto']);
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $partitura = Partitura::factory()->create(['user_id' => $user1->id]);

        $this->actingAs($user2);

        Livewire::test(EditPartitura::class, ['partitura' => $partitura])
            ->assertStatus(403);
    }
}
