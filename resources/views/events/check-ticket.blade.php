@extends('layouts.app')

@section('title', 'Cek Tiket Saya')

@section('content')
    <div class="container" style="margin-top: 40px; margin-bottom: 60px; max-width: 800px;">

        <div style="text-align: center; margin-bottom: 32px;">
            <h1 style="font-size: 32px; font-family: 'Oswald';">Cek Tiket & Status Kehadiran</h1>
            <p style="color: var(--text-muted); margin-top: 8px;">Masukkan email yang Anda gunakan saat mendaftar event.</p>
        </div>

        <div
            style="background: #fff; padding: 32px; border-radius: 8px; border: 1px solid var(--border-color); margin-bottom: 32px;">
            <form method="POST" action="{{ route('events.check_ticket_post') }}" style="display: flex; gap: 12px;">
                @csrf
                <!-- Ubah name="email" menjadi name="search" dan type menjadi text -->
                <input type="text" name="search" required placeholder="Masukkan email atau nama Anda..."
                    style="flex: 1; padding: 14px; border: 1px solid var(--border-color); border-radius: 6px; font-size: 15px;">
                <button type="submit" class="btn" style="padding: 0 24px;">Cari Tiket</button>
            </form>
        </div>

        <!-- Hasil Pencarian -->
        @if ($registrations !== null)
            <h3 style="font-size: 20px; margin-bottom: 16px;">Hasil Pencarian:</h3>

            @if ($registrations->isEmpty())
                <div style="background: #FEE2E2; padding: 20px; border-radius: 8px; text-align: center; color: #991B1B;">
                    Tidak ada tiket yang terdaftar dengan email tersebut.
                </div>
            @else
                <div style="display: grid; gap: 16px;">
                    @foreach ($registrations as $reg)
                        <div
                            style="background: #fff; border: 1px solid var(--border-color); border-left: 4px solid var(--primary); border-radius: 8px; padding: 24px; margin-bottom: 16px;">
                            <div
                                style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
                                <div>
                                    <h4 style="font-size: 20px; margin-bottom: 8px; font-family: 'Oswald';">
                                        {{ $reg->event->title }}</h4>
                                    <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 4px;">👤 Atas nama:
                                        <strong>{{ $reg->guest_name }}</strong>
                                    </p>

                                    <!-- Di bawah tulisan "Atas nama" -->
                                    <div
                                        style="display: inline-block; background: {{ $reg->ticket_type == 'VIP' ? '#FEF3C7' : '#E0F2FE' }}; color: {{ $reg->ticket_type == 'VIP' ? '#92400E' : '#0369A1' }}; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; margin-bottom: 8px;">
                                        TIKET {{ strtoupper($reg->ticket_type) }}
                                    </div>

                                    <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 4px;">📅
                                        {{ $reg->event->event_date->format('d F Y, H:i') }} WIB</p>
                                    <p style="color: var(--text-muted); font-size: 14px;">📍 {{ $reg->event->location }}</p>
                                </div>

                                <!-- FITUR BARU: Countdown Timer -->
                                <div
                                    style="margin-top: 12px; background: #111827; color: #fff; padding: 12px; border-radius: 6px; display: inline-block;">
                                    <p
                                        style="font-size: 11px; text-transform: uppercase; color: #9CA3AF; margin-bottom: 4px;">
                                        Sisa Waktu:</p>
                                    <div class="countdown-timer"
                                        data-date="{{ $reg->event->event_date->toIso8601String() }}"
                                        style="font-family: 'Oswald'; font-size: 16px; font-weight: 700; color: #FBBF24;">
                                        Memuat...</div>
                                </div>

                                <div style="text-align: right;">
                                    @if ($reg->status === 'attended')
                                        <div
                                            style="background: #D1FAE5; color: #065F46; padding: 8px 16px; border-radius: 4px; font-weight: 700; font-size: 14px; margin-bottom: 12px; display: inline-block;">
                                            ✓ SUDAH HADIR</div>
                                    @else
                                        <div
                                            style="background: #FEF3C7; color: #92400E; padding: 8px 16px; border-radius: 4px; font-weight: 700; font-size: 14px; margin-bottom: 12px; display: inline-block;">
                                            ⏳ BELUM HADIR</div>
                                    @endif
                                    <br>
                                    <a href="{{ route('events.download_ticket', $reg->qr_token) }}" class="btn btn-sm"
                                        style="background: #3B82F6; color: white; text-decoration: none;">🖨 Cetak Tiket
                                        PDF</a>
                                </div>
                            </div>

                            <div
                                style="margin-top: 16px; padding-top: 16px; border-top: 1px dashed var(--border-color); font-size: 12px; color: var(--text-muted); font-family: monospace;">
                                KODE TIKET: {{ $reg->qr_token }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const timers = document.querySelectorAll('.countdown-timer');

            timers.forEach(timer => {
                const eventDate = new Date(timer.getAttribute('data-date')).getTime();

                const updateTimer = setInterval(function() {
                    const now = new Date().getTime();
                    const distance = eventDate - now;

                    if (distance < 0) {
                        clearInterval(updateTimer);
                        timer.innerHTML = "EVENT BERLANGSUNG";
                        return;
                    }

                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    timer.innerHTML = `${days}h ${hours}j ${minutes}m ${seconds}d`;
                }, 1000);
            });
        });
    </script>
@endsection
