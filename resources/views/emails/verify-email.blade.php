<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verifica tu correo</title>
</head>

<body style="margin:0; padding:0; background:#f4f6f8; font-family:Arial, Helvetica, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table width="600" style="background:white; margin-top:40px; border-radius:10px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.05);">

                    <tr>
                        <td style="background:#0f172a; padding:30px; text-align:center;">
                            {{-- USAMOS $message->embed PARA QUE EL LOGO NO SALGA ROTO --}}
                            <img src="{{ $message->embed(public_path('logo.png')) }}" alt="Harpix" style="height:60px; display:block; margin:0 auto;">
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:40px; color:#333;">
                            <h2 style="margin-top:0;">¡Hola {{ $user->name }}! 👋</h2>

                            <p>
                                Gracias por registrarte en <strong>Harpix</strong>.
                                Estamos encantados de que formes parte de nuestra comunidad musical.
                            </p>

                            <p>
                                Para activar tu cuenta y comenzar a gestionar tu biblioteca de partituras,
                                confirma tu correo electrónico pulsando el botón:
                            </p>

                            <p style="text-align:center; margin:35px 0;">
                                <a href="{{ $verificationUrl }}"
                                   style="background:#2563eb; color:white; padding:14px 28px; text-decoration:none; border-radius:6px; font-weight:bold; display:inline-block;">
                                    Confirmar mi cuenta
                                </a>
                            </p>

                            <p style="font-size:14px; color:#666;">
                                Este enlace expirará en <strong>60 minutos</strong>.
                            </p>

                            <p style="font-size:14px; color:#666;">
                                Si no has creado esta cuenta, puedes ignorar este mensaje.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="background:#f1f5f9; padding:20px; text-align:center; font-size:12px; color:#666;">
                            <p style="margin:0;">
                                © {{ date('Y') }} Harpix · Biblioteca de partituras
                            </p>
                            <p style="margin:5px 0 0 0;">
                                Soporte: soporte@harpix.com
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
