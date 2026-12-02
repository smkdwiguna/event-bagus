<!DOCTYPE html>
<html>
<head>
    <title>Tiket Event</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; background: #f4f4f4; padding: 20px; }
        .ticket-container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .header { background: #111827; color: #fff; padding: 30px; text-align: center; }
        .header h1 { margin: 0; font-size: 28px; letter-spacing: 2px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; color: #9CA3AF; font-size: 14px; }
        .body { padding: 30px; }
        .event-title { font-size: 22px; font-weight: bold; color: #B91C1C; margin-top: 0; text-align: center; text-transform: uppercase; }
        .details-table { width: 100%; margin-bottom: 30px; }
        .details-table td { padding: 8px 0; font-size: 14px; }
        .details-table td.label { font-weight: bold; color: #6B7280; width: 40%; }
        .qr-section { text-align: center; border-top: 2px dashed #E5E7EB; border-bottom: 2px dashed #E5E7EB; padding: 30px 0; margin-bottom: 30px; }
        .qr-section img { width: 200px; height: 200px; }
        .token { font-family: 'Courier New', Courier, monospace; background: #F3F4F6; padding: 10px 20px; border-radius: 6px; display: inline-block; font-weight: bold; font-size: 16px; letter-spacing: 1px; }
        .footer { text-align: center; font-size: 12px; color: #9CA3AF; padding-bottom: 20px; }
    </style>
</head>
<body>
    <div class="ticket-container">
        <div class="header">
            <h1>E-Tiket Resmi</h1>
            <p>EventWeb Indonesia</p>
        </div>
        <div class="body">
            <h2 class="event-title">{{ $registration->event->title }}</h2>

            <table class="details-table">
                <tr>
                    <td class="label">Nama Peserta</td>
                    <td>: {{ $registration->guest_name }}</td>
                </tr>
                <tr>
                    <td class="label">Email</td>
                    <td>: {{ $registration->guest_email }}</td>
                </tr>
                <tr>
                    <td class="label">Tanggal & Waktu</td>
                    <td>: {{ $registration->event->event_date->format('d F Y, H:i') }} WIB</td>
                </tr>
                <tr>
                    <td class="label">Lokasi</td>
                    <td>: {{ $registration->event->location }}</td>
                </tr>
            </table>

            <div class="qr-section">
                <img src="data:image/svg+xml;base64,{{ $qrImage }}">
                <br><br>
                <div class="token">{{ $registration->qr_token }}</div>
            </div>

            <p><strong>Tipe Tiket:</strong> {{ $registration->ticket_type }}</p>

            <div class="footer">
                Tunjukkan e-tiket ini (dari layar HP atau cetak) kepada panitia di pintu masuk.<br>
                QR Code bersifat unik dan hanya dapat di-scan satu kali.
            </div>
        </div>
    </div>
</body>
</html>
