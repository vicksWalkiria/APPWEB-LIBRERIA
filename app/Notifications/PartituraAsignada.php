<?php

namespace App\Notifications;

use App\Models\Partitura;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PartituraAsignada extends Notification
{
    use Queueable;

    public $partitura;

    public function __construct(Partitura $partitura)
    {
        $this->partitura = $partitura;
    }

    // Queremos que se guarde en la base de datos
    public function via($notifiable)
    {
        return ['database'];
    }

    // Datos que se guardarán en el JSON de la tabla notifications
    public function toArray($notifiable)
    {
        return [
            'partitura_id' => $this->partitura->id,
            'titulo' => 'Nueva partitura disponible',
            'mensaje' => "Se ha añadido la partitura: {$this->partitura->nombre}",
            'url' => route('partituras.index'), // O el link directo
        ];
    }
}
