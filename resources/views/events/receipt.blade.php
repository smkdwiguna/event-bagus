<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pendaftaran - {{ $registration->qr_token }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; background: #F3F4F6; display: flex; justify-content: center; padding: 40px; }
        .receipt { background: #fff; width: 400px; padding: 30px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); position: relative; }
        .receipt::after { content: ''; position: absolute; bottom: -10px; left: 0; width: 100%; height: 10px; background: linear-gradient(-45deg, transparent 33.33%, #fff 33.33%, #fff 66.66%, transparent 66.66%), linear-gradient(45deg, transparent 33.33%, #fff 33.33%, #fff 66.66%, transparent 66.66%); background-size: 20px 20px; }
        .header { text-align: center; border-bottom: 2px dashed #333; padding-bottom: 20px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; font-size: 12px; color: #666; }
        .details { font-size: 14px; line-height: 1.8; margin-bottom: 20px; }
        .details .row { display: flex; justify-content: space-between; }
        .details .row span:first-child { color: #666; }
        .details .row span:last-child { font-weight: bold; text-align: right; max-width: 60%; }
        .footer { text-align: center; border-top: 2px dashed #333; padding-top: 20px; font-size: 12px; color: #666; }
        .qr-token { font-size: 16px; font-weight: bold; text-align: center; background: #F3F4F6; padding: 10px; margin: 20px 0; letter-spacing: 1px; }
        @media print {
            body { background: #fff; padding: 0; }
            .receipt { box-shadow: none; width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <h1>EVENTWEB</h1>
            <p>Pusat Informasi & Tiket Event Indonesia</p>
            <p>Struk Pendaftaran Resmi</p>
        </div>

        <div class="details">
            <div class="row"><span>Tanggal Daftar</span> <span>{{ $registration->created_at->format('d/m/Y H:i') }}</span></div>
            <div class="row"><span>No. Referensi</span> <span>#{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}</span></div>
            <div class="row"><span>Nama Peserta</span> <span>{{ $registration->guest_name }}</span></div>
            <div class="row"><span>Email</span> <span>{{ $registration->guest_email }}</span></div>
            <hr style="border: none; border-top: 1px dashed #ccc; margin: 10px 0;">
            <div class="row"><span>Event</span> <span>{{ $registration->event->title }}</span></div>
            <div class="row"><span>Tanggal Event</span> <span>{{ $registration->event->event_date->format('d/m/Y H:i') }}</span></div>
            <div class="row"><span>Lokasi</span> <span>{{ $registration->event->location }}</span></div>
            <div class="row"><span>Status</span> <span style="color: {{ $registration->status == 'attended' ? '#10B981' : '#F59E0B' }};">{{ $registration->status == 'attended' ? 'HADIR' : 'TERDAFTAR' }}</span></div>
        </div>

        <div class="qr-token">
            {{ $registration->qr_token }}
        </div>

        <div class="footer">
            <p>Terima kasih telah mendaftar.</p>
            <p>Tunjukkan struk ini kepada panitia saat hadir.</p>
            <p style="margin-top: 10px; font-size: 10px;">Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
        </div>
    </div>

    <!-- Tombol Print (Akan hilang saat dicetak) -->
    <div class="no-print" style="position: fixed; bottom: 30px; right: 30px;">
        <button onclick="window.print()" style="background: #B91C1C; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: bold; cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            🖨 Cetak Struk
        </button>
    </div>
</body>
</html>
