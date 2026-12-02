<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Registrasi Berhasil</title>
</head>

<body style="font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px;">
    <h2 style="color: #667eea;">Halo {{ $registration->guest_name }},</h2>
    <p>Terima kasih telah mendaftar di event <strong>{{ $event->title }}</strong></p>

    <table style="margin: 20px 0;">
        <tr>
            <td style="padding: 6px;"><strong>Tanggal:</strong></td>
            <td style="padding: 6px;">{{ $event->event_date->format('d F Y, H:i') }}</td>
        </tr>
        <tr>
            <td style="padding: 6px;"><strong>Lokasi:</strong></td>
            <td style="padding: 6px;">{{ $event->location }}</td>
        </tr>
    </table>

    <p>Tunjukkan QR Code berikut kepada admin saat hadir:</p>

    <div style="text-align: center; margin: 20px 0;">
        <img src="data:image/svg+xml;base64,{{ $qrImage }}" alt="QR Code"
            style="border: 1px solid #ccc; padding: 10px;">
    </div>

        <p style="text-align: center; margin-top: 20px;">
        <a href="{{ route('events.public_ticket', $registration->qr_token) }}" style="background: #B91C1C; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-weight: bold;">
            Lihat Tiket Online
        </a>
    </p>

    <p><strong>Kode QR:</strong> <code>{{ $registration->qr_token }}</code></p>
    <p><strong>Tipe Tiket:</strong> {{ $registration->ticket_type }}</p>

    <hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;">
    <p style="color: #999; font-size: 12px;">Email ini dikirim otomatis oleh sistem.</p>

    <p style="color: #dc2626; font-size: 12px; font-weight: bold; text-align: center; margin-top: 10px;">
        ⚠️ PENTING: Jangan bagikan QR Code ini kepada siapa pun. QR Code ini bersifat unik dan hanya bisa discan satu
        kali.
    </p>
</body>

</html>
