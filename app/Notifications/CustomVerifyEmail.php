<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\HtmlString;

class CustomVerifyEmail extends VerifyEmail
{
    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);
        $logoUrl = config('app.url') . '/img/logo.png';

        return (new MailMessage)
            ->subject('Confirma tu cuenta en Harpix')
            ->line(new HtmlString('<p style="text-align: center;"><img src="' . $logoUrl . '" alt="Harpix Logo" style="max-width: 150px; margin-bottom: 20px;"></p>'))
            ->greeting('¡Hola, ' . $notifiable->name . '!')
            ->line('Gracias por registrarte en Harpix. Estamos encantados de que formes parte de nuestra comunidad musical.')
            ->line('Para completar tu registro y comenzar a gestionar tu biblioteca de partituras, por favor confirma tu dirección de correo electrónico haciendo clic en el siguiente botón:')
            ->action('Confirmar mi cuenta', $verificationUrl)
            ->line('Este enlace de verificación expirará en 60 minutos.')
            ->line('Si no has creado ninguna cuenta, no es necesario realizar ninguna acción adicional.')
            ->line(new HtmlString('Si tienes alguna duda, puedes contactar con nuestro equipo de soporte respondiendo a este correo.'))
            ->salutation('Atentamente, el equipo de Harpix');
    }
}