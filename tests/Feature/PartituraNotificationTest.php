<?php

use App\Models\User;
use App\Models\Partitura;
use App\Models\TipoPartitura;
use App\Notifications\PartituraAsignada;
use Illuminate\Support\Facades\Notification;

test('se envía una notificación cuando se edita una partitura', function () {

    Notification::fake();


    $admin = User::factory()->create(['is_admin' => true]);
    $tipo = TipoPartitura::factory()->create();
    $partitura = Partitura::factory()->create([
        'user_id' => $admin->id,
        'tipo_partitura_id' => $tipo->id
    ]);


    $partitura->update(['nombre' => 'Nombre Editado']);
    $admin->notify(new PartituraAsignada($partitura, 'actualizada'));


    Notification::assertSentTo(
        $admin,
        PartituraAsignada::class,
        function ($notification) {

            return $notification->tipo === 'actualizada';
        }
    );
});
