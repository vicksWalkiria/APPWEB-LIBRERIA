<?php

namespace App\Notifications;

use App\Models\Partitura;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PartituraAsignada extends Notification
{
    use Queueable;

    public $partitura;
    public $tipo; // 'creada' o 'actualizada'


    public function __construct(Partitura $partitura, $tipo = 'creada')
    {
        $this->partitura = $partitura;
        $this->tipo = $tipo;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {

        $asunto = $this->tipo === 'creada'
            ? 'Nueva partitura: ' . $this->partitura->nombre
            : 'Partitura actualizada: ' . $this->partitura->nombre;

        $mensajePrincipal = $this->tipo === 'creada'
            ? 'Se ha añadido una nueva partitura a tu biblioteca.'
            : 'Se han realizado cambios en una partitura de tu biblioteca.';

        return (new MailMessage)
            ->subject($asunto)
            ->greeting('¡Hola, ' . $notifiable->name . '!')
            ->line($mensajePrincipal)
            ->line('**Nombre:** ' . $this->partitura->nombre)
            ->line('**Compositor:** ' . $this->partitura->compositor)
            ->action('Ver Partituras', route('partituras.index'));
    }

    public function toArray($notifiable)
    {

        $titulo = $this->tipo === 'creada'
            ? 'Nueva partitura disponible'
            : 'Partitura actualizada';

        $texto = $this->tipo === 'creada'
            ? "Se ha añadido: {$this->partitura->nombre}"
            : "Se ha modificado: {$this->partitura->nombre}";

        return [
            'partitura_id' => $this->partitura->id,
            'titulo' => $titulo,
            'mensaje' => $texto,
            'url' => route('partituras.index'),
        ];
    }
}
