<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\HtmlString;

class CustomVerifyEmail extends VerifyEmail
{
    public function toMail($notifiable) {
    $verificationUrl = $this->verificationUrl($notifiable);
    $logoUrl = config('app.url') . '/img/logo.png';

    return (new MailMessage)
        ->subject('Confirma tu cuenta en Harpix')
        ->view('emails.verify-email', [
            'user' => $notifiable,
            'verificationUrl' => $verificationUrl,
            'logoUrl' => $logoUrl,
        ]);
}
}

?>