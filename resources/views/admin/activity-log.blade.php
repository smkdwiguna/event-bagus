@extends('layouts.app')

@section('title', 'Log Aktivitas Kehadiran')

@section('content')
<div class="container" style="margin-top: 40px; margin-bottom: 60px;">
    <div style="margin-bottom: 32px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; color: var(--text-main); font-family: 'Oswald';">LOG AKTIVITAS</h1>
            <p style="color: var(--text-muted); margin-top: 4px;">Riwayat pemindaian QR Code kehadiran tamu.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn">Kembali ke Dashboard</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Waktu Scan</th>
                    <th>Nama Tamu</th>
                    <th>Email</th>
                    <th>Event</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td><strong style="color: var(--primary);">{{ $log->attended_at->format('d M Y, H:i:s') }}</strong></td>
                        <td>{{ $log->guest_name }}</td>
                        <td>{{ $log->guest_email }}</td>
                        <td>{{ $log->event->title }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 40px; color: var(--text-muted);">Belum ada aktivitas scan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 24px;">
        {{ $logs->links() }}
    </div>
</div>
@endsection
