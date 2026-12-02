@extends('layouts.app')

@section('title', $event->title)

@section('meta_description', Str::limit($event->description, 150))
@section('meta_image', $event->poster ? Storage::url($event->poster) :
    'https://cdn-icons-png.flaticon.com/512/3094/3094617.png')

@section('content')
    <div class="container" style="margin-top: 24px; margin-bottom: 60px;">

        <!-- Breadcrumb -->
        <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 16px;">
            <a href="{{ route('events.index') }}" style="text-decoration: none; color: var(--text-muted);">Home</a>
            / <span style="color: var(--primary); font-weight: 600;">Detail Event</span>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px;">

            <!-- KIRI: Konten Utama -->
            <div>
                <!-- Judul -->
                <h1
                    style="font-size: 36px; line-height: 1.3; margin-bottom: 16px; text-transform: none; color: var(--text-main);">
                    {{ $event->title }}</h1>

                <!-- Meta Info -->
                <div
                    style="display: flex; gap: 24px; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 16px; margin-bottom: 24px; font-size: 14px; color: var(--text-muted);">
                    <div style="display: flex; align-items: center; gap: 6px;">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        {{ $event->event_date->format('d F Y, H:i') }} WIB
                    </div>
                    <div style="display: flex; align-items: center; gap: 6px;">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                            </path>
                        </svg>
                        {{ $event->location }}
                    </div>
                </div>

                <!-- Gambar Utama -->
                <div
                    style="width: 100%; height: 400px; background: #E5E7EB; border-radius: 8px; overflow: hidden; margin-bottom: 24px;">
                    @if ($event->poster)
                        <img src="{{ Storage::url($event->poster) }}" alt="{{ $event->title }}"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <div
                            style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #1F2937; color: #fff;">
                            <span style="font-size: 40px; font-weight: 700; font-family: 'Oswald';">EVENT WEB</span>
                        </div>
                    @endif
                </div>

                <!-- Deskripsi -->
                <div style="background: #fff; padding: 32px; border: 1px solid var(--border-color); border-radius: 8px;">
                    <h2
                        style="font-size: 20px; margin-bottom: 16px; border-left: 4px solid var(--primary); padding-left: 12px;">
                        Tentang Event</h2>
                    <p style="color: var(--text-muted); line-height: 1.8; font-size: 16px;">{{ $event->description }}</p>
                </div>
            </div>

            <!-- FITUR BARU: Countdown Timer -->
            <div
                style="background: #111827; color: #fff; padding: 16px; border-radius: 8px; text-align: center; margin-bottom: 24px;">
                <p
                    style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: #9CA3AF; margin-bottom: 8px;">
                    Event Dimulai Dalam</p>
                <div id="countdown" style="font-family: 'Oswald'; font-size: 24px; font-weight: 700; color: #FBBF24;">
                    Memuat...</div>
            </div>

            <script>
                // Ambil tanggal event dari Laravel (format ISO)
                const eventDate = new Date("{{ $event->event_date->toIso8601String() }}").getTime();

                const timer = setInterval(function() {
                    const now = new Date().getTime();
                    const distance = eventDate - now;

                    if (distance < 0) {
                        clearInterval(timer);
                        document.getElementById("countdown").innerHTML = "EVENT SEDANG BERLANGSUNG";
                        return;
                    }

                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    document.getElementById("countdown").innerHTML =
                        days + "h " + hours + "j " + minutes + "m " + seconds + "d";
                }, 1000);
            </script>

            <!-- KANAN: Sidebar Form Pendaftaran -->
            <div>
                <div
                    style="background: #fff; border: 1px solid var(--border-color); border-top: 4px solid var(--primary); border-radius: 8px; padding: 24px; position: sticky; top: 24px;">
                    <h3 style="font-size: 20px; margin-bottom: 8px;">Ambil Tiket</h3>
                    <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 20px;">Dapatkan QR Code eksklusif
                        via email.</p>

                    <!-- Tombol Share Media Sosial -->
                    <div
                        style="margin-top: 24px; background: #fff; padding: 24px; border: 1px solid var(--border-color); border-radius: 8px; text-align: center;">
                        <p style="font-size: 14px; font-weight: 700; margin-bottom: 12px;">Bagikan Event Ini</p>
                        <div style="display: flex; justify-content: center; gap: 12px;">
                            <!-- WhatsApp -->
                            <a href="https://wa.me/?text=Ayo%20daftar%20event%20{{ urlencode($event->title) }}%20di%20sini:%20{{ urlencode(url()->current()) }}"
                                target="_blank"
                                style="background: #25D366; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                                <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.885-9.885 9.885m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.652a11.882 11.882 0 005.71 1.454h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                                </svg>
                            </a>
                            <!-- Facebook -->
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                target="_blank"
                                style="background: #1877F2; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                                <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                </svg>
                            </a>
                            <!-- Twitter / X -->
                            <a href="https://twitter.com/intent/tweet?text=Ayo%20daftar%20event%20{{ urlencode($event->title) }}&url={{ urlencode(url()->current()) }}"
                                target="_blank"
                                style="background: #000; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                                <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Status Kuota -->
                    <div
                        style="background: #F9FAFB; padding: 16px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 24px;">
                        <div
                            style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; margin-bottom: 8px;">
                            <span>Sisa Kuota</span>
                            <span style="color: var(--primary);">{{ $event->quota - $count }} / {{ $event->quota }}</span>
                        </div>
                        <div style="width: 100%; height: 6px; background: #E5E7EB; border-radius: 10px; overflow: hidden;">
                            <div
                                style="height: 100%; background: var(--primary); border-radius: 10px; width: {{ ($count / $event->quota) * 100 }}%;">
                            </div>
                        </div>
                    </div>

                    @if ($event->is_closed || $count >= $event->quota || \Carbon\Carbon::now()->greaterThan($event->event_date))
                        <div style="background: #FEE2E2; padding: 20px; border-radius: 8px; text-align: center;">
                            <h4 style="color: #991B1B; font-weight: 700; margin-bottom: 4px;">Pendaftaran Ditutup</h4>
                            <p style="color: #B91C1C; font-size: 13px;">
                                @if ($event->is_closed)
                                    Admin telah menutup pendaftaran untuk event ini.
                                @elseif($count >= $event->quota)
                                    Kuota pendaftaran sudah penuh.
                                @else
                                    Event ini sudah berlangsung atau telah kedaluwarsa.
                                @endif
                            </p>
                        </div>
                    @else
                        <!-- Form pendaftaran tetap ada di sini -->
                        <!-- Form pendaftaran tetap ada di sini -->
                        <form method="POST" action="{{ route('events.register', $event->id) }}">
                            @csrf
                            <div style="margin-bottom: 16px;">
                                <label style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px;">Nama
                                    Lengkap</label>
                                <input type="text" name="guest_name" required
                                    style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; font-family: inherit; font-size: 14px;"
                                    placeholder="Nama Anda">
                            </div>
                            <div style="margin-bottom: 24px;">
                                <label style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px;">Alamat
                                    Email</label>
                                <input type="email" name="guest_email" required
                                    style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; font-family: inherit; font-size: 14px;"
                                    placeholder="email@example.com">
                                <p style="font-size: 11px; color: var(--text-muted); margin-top: 6px;">*Tiket QR akan
                                    dikirim ke email ini.</p>
                            </div>

                            <div style="margin-bottom: 24px;">
                                <label
                                    style="display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px; color: var(--text-main);">Kode
                                    Voucher (Opsional)</label>
                                <input type="text" name="voucher_code" placeholder="Contoh: VIP2024"
                                    style="width: 100%; padding: 14px; border: 2px solid var(--border-color); border-radius: 10px; font-family: inherit; font-size: 15px;">
                                <p style="font-size: 11px; color: var(--text-muted); margin-top: 6px;">*Gunakan kode VIP2024
                                    untuk mendapatkan tiket VIP.</p>
                            </div>

                            <button type="submit" class="btn"
                                style="width: 100%; padding: 14px; font-size: 15px;">Daftar & Kirim Tiket</button>
                        </form>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <style>
        @media (max-width: 768px) {
            div[style*="grid-template-columns: 2fr 1fr"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
@endsection
