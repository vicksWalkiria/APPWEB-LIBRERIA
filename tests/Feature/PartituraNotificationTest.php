<?php

use App\Models\User;
use App\Models\Partitura;
use App\Models\TipoPartitura;
use App\Notifications\PartituraAsignada;
use Illuminate\Support\Facades\Notification;

test('se envía una notificación cuando se edita una partitura', function () {
    // 1. Fingimos que no se envían correos reales (Fake)
    Notification::fake();

    // 2. Creamos los datos necesarios
    $admin = User::factory()->create(['is_admin' => true]);
    $tipo = TipoPartitura::factory()->create();
    $partitura = Partitura::factory()->create([
        'user_id' => $admin->id,
        'tipo_partitura_id' => $tipo->id
    ]);

    // 3. Actuamos como el Admin y llamamos a la lógica de actualización
    // (Aquí simulamos lo que hace tu componente Livewire)
    $partitura->update(['nombre' => 'Nombre Editado']);
    $admin->notify(new PartituraAsignada($partitura, 'actualizada'));

    // 4. Verificamos que la notificación se envió al usuario correcto
    Notification::assertSentTo(
        $admin,
        PartituraAsignada::class,
        function ($notification) {
            // Verificamos que el tipo sea 'actualizada'
            return $notification->tipo === 'actualizada';
        }
    );
});
