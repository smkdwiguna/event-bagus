<!DOCTYPE html>
<html>
<head>
    <title>Daftar Hadir Peserta</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 5px; }
        p { text-align: center; margin-top: 0; color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .status-hadir { color: green; font-weight: bold; }
        .status-belum { color: red; }
    </style>
</head>
<body>
    <h2>DAFTAR HADIR PESERTA</h2>
    <p>Event: <strong>{{ $event->title }}</strong> | Tanggal: {{ $event->event_date->format('d/m/Y H:i') }} | Lokasi: {{ $event->location }}</p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama Peserta</th>
                <th width="25%">Email</th>
                <th width="20%">Waktu Kehadiran</th>
                <th width="15%">Status</th>
                <th width="10%">Tanda Tangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrations as $index => $reg)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $reg->guest_name }}</td>
                    <td>{{ $reg->guest_email }}</td>
                    <td>{{ $reg->attended_at ? $reg->attended_at->format('d/m/Y H:i') : '-' }}</td>
                    <td class="{{ $reg->status == 'attended' ? 'status-hadir' : 'status-belum' }}">
                        {{ $reg->status == 'attended' ? 'HADIR' : 'BELUM' }}
                    </td>
                    <td></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
