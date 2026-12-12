<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nueva solicitud</title>
</head>
<body style="margin:0;padding:24px;background:#0d0912;font-family:Arial,Helvetica,sans-serif;color:#ffffff;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;margin:0 auto;background:#140e1c;border:1px solid rgba(255,255,255,.1);border-radius:18px;">
        <tr>
            <td style="padding:28px 28px 8px;">
                <p style="margin:0;font-size:12px;font-weight:bold;letter-spacing:.18em;text-transform:uppercase;color:#f2c14e;">Nueva solicitud · Booking</p>
                <h1 style="margin:10px 0 0;font-size:26px;line-height:1.2;text-transform:uppercase;">{{ $booking->event_type }} – {{ $booking->name }}</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:16px 28px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;color:#c9bfd4;">
                    @foreach ([
                        'Nombre' => $booking->name,
                        'Celular' => $booking->phoneFormatted(),
                        'Fecha' => $booking->event_date?->locale('es')->translatedFormat('l j \d\e F \d\e Y') ?? 'Por definir',
                        'Tipo de evento' => $booking->event_type,
                        'Paquete' => $booking->package,
                        'Distrito / ciudad' => $booking->location ?? '—',
                    ] as $label => $value)
                        <tr>
                            <td style="padding:8px 0;border-bottom:1px solid rgba(255,255,255,.08);color:#a89bb6;width:40%;">{{ $label }}</td>
                            <td style="padding:8px 0;border-bottom:1px solid rgba(255,255,255,.08);color:#ffffff;font-weight:bold;">{{ $value }}</td>
                        </tr>
                    @endforeach
                </table>
                @if ($booking->message)
                    <p style="margin:18px 0 0;font-size:13px;color:#a89bb6;">Mensaje</p>
                    <p style="margin:6px 0 0;font-size:15px;line-height:1.5;color:#ffffff;white-space:pre-line;">{{ $booking->message }}</p>
                @endif
            </td>
        </tr>
        <tr>
            <td style="padding:12px 28px 28px;">
                <a href="{{ $whatsappUrl }}" style="display:inline-block;padding:14px 24px;border-radius:999px;background:#25d366;color:#06240f;font-weight:bold;text-decoration:none;">Responder por WhatsApp al {{ $booking->phoneFormatted() }}</a>
                <p style="margin:18px 0 0;font-size:12px;color:#a89bb6;">Recibido el {{ $booking->created_at?->locale('es')->translatedFormat('j \d\e F, g:i A') }} · Gestiona esta solicitud en {{ url('/admin/solicitudes') }}</p>
            </td>
        </tr>
    </table>
</body>
</html>
