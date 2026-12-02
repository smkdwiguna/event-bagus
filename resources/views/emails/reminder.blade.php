<!DOCTYPE html>
<html>
<head>
    <title>Pengingat Acara</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 20px auto; padding: 20px; border: 1px solid #eee; border-radius: 8px; }
        .header { background: #B91C1C; color: white; padding: 15px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { padding: 20px; background: #f9f9f9; }
        .footer { text-align: center; font-size: 12px; color: #888; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Pengingat Acara Besok!</h2>
        </div>
        <div class="content">
            <p>Jangan lupa, acara <strong>{{ $event->title }}</strong> akan berlangsung besok.</p>
            <p><strong>Tanggal:</strong> {{ $event->event_date->format('d F Y, H:i') }} WIB</p>
            <p><strong>Lokasi:</strong> {{ $event->location }}</p>
            <p>Pastikan Anda membawa E-Tiket (QR Code) yang sudah kami kirimkan sebelumnya untuk melakukan scan kehadiran di pintu masuk.</p>
            <p>Sampai jumpa!</p>
        </div>
        <div class="footer">
            Email ini dikirim otomatis oleh EventWeb Indonesia.
        </div>
    </div>
</body>
</html>
