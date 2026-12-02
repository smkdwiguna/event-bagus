@extends('layouts.app')

@section('title', 'Registrasi Berhasil')

@section('content')
    <div
        style="display: flex; align-items: center; justify-content: center; min-height: 70vh; padding: 20px; background: #F3F4F6;">
        <div
            style="background: #fff; padding: 40px; border-radius: 8px; text-align: center; max-width: 500px; width: 100%; border: 1px solid var(--border-color); border-top: 4px solid #10B981; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">

            <div
                style="width: 80px; height: 80px; background: #D1FAE5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px;">
                <svg width="40" height="40" fill="none" stroke="#059669" stroke-width="3" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>

            <h1 style="font-size: 28px; margin-bottom: 12px; color: var(--text-main); font-family: 'Oswald';">REGISTRASI
                BERHASIL!</h1>

            <p style="color: var(--text-muted); margin-bottom: 24px; font-size: 15px; line-height: 1.6;">
                Terima kasih, <strong>{{ $registration->guest_name }}</strong>.<br>
                Tiket QR Code Anda telah dikirim ke email <strong
                    style="color: var(--primary);">{{ $registration->guest_email }}</strong>.
            </p>

            <!-- Kotak Kode Tiket dengan Tombol Copy -->
            <div
                style="background: #F9FAFB; border: 1px dashed #D1D5DB; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 8px;">Kode Tiket (Bisa di-copy):</p>
                <div style="display: flex; gap: 8px; justify-content: center; align-items: center;">
                    <input type="text" id="ticketCode" value="{{ $registration->qr_token }}" readonly
                        style="font-family: monospace; font-size: 14px; font-weight: 700; color: var(--text-main); padding: 8px; border: 1px solid #D1D5DB; border-radius: 4px; width: 100%; text-align: center; background: #fff;">
                    <button onclick="copyCode()" class="btn btn-sm" style="background: #3B82F6;">Copy</button>
                </div>
            </div>

            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 24px;">
                Silakan cek kotak masuk email Anda (atau Mailpit di <a href="http://localhost:8025" target="_blank"
                    style="color: var(--primary);">localhost:8025</a>) untuk melihat QR Code.
            </p>

            <!-- Tombol Kembali yang lama -->
            <a href="{{ route('events.index') }}" class="btn"
                style="width: 100%; padding: 14px; margin-bottom: 12px; display: block;">Kembali ke Beranda</a>

            <a href="{{ route('events.receipt', $registration->qr_token) }}" target="_blank" class="btn"
                style="width: 100%; padding: 14px; background: #4B5563; display: block; margin-top: 12px;">🧾 Lihat Struk
                Digital</a>
                <br>
            <!-- TAMBAHKAN TOMBOL DOWNLOAD INI -->
            <a href="{{ route('events.download_ticket', $registration->qr_token) }}" class="btn"
                style="width: 100%; padding: 14px; background: #10B981; display: block;">⬇ Download Tiket (PDF)</a>

            <!-- Tombol Share WhatsApp -->
            <a href="https://wa.me/?text=Halo,%20saya%20telah%20mendaftar%20di%20event%20{{ urlencode($event->title) }}.%20Kode%20Tiket%20saya:%20{{ $registration->qr_token }}.%20Sampai%20jumpa%20di%20lokasi!"
                target="_blank" class="btn"
                style="width: 100%; padding: 14px; background: #25D366; display: block; margin-top: 12px; color: white; text-decoration: none;">
                💬 Kirim ke WhatsApp
            </a>
        </div>
    </div>

    <script>
        function copyCode() {
            var copyText = document.getElementById("ticketCode");
            copyText.select();
            copyText.setSelectionRange(0, 99999); /* Untuk mobile */
            navigator.clipboard.writeText(copyText.value);

            // Ubah teks tombol sementara sebagai feedback
            var btn = event.target;
            var originalText = btn.innerText;
            btn.innerText = "Tercopy!";
            btn.style.background = "#10B981";
            setTimeout(function() {
                btn.innerText = originalText;
                btn.style.background = "#3B82F6";
            }, 2000);
        }
    </script>

    <!-- Library Confetti -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Konfigurasi ledakan confetti
            var duration = 3 * 1000;
            var animationEnd = Date.now() + duration;
            var defaults = {
                startVelocity: 30,
                spread: 360,
                ticks: 60,
                zIndex: 0
            };

            function randomInRange(min, max) {
                return Math.random() * (max - min) + min;
            }

            var interval = setInterval(function() {
                var timeLeft = animationEnd - Date.now();

                if (timeLeft <= 0) {
                    return clearInterval(interval);
                }

                var particleCount = 50 * (timeLeft / duration);
                // Ledakan dari kiri dan kanan
                confetti(Object.assign({}, defaults, {
                    particleCount,
                    origin: {
                        x: randomInRange(0.1, 0.3),
                        y: Math.random() - 0.2
                    }
                }));
                confetti(Object.assign({}, defaults, {
                    particleCount,
                    origin: {
                        x: randomInRange(0.7, 0.9),
                        y: Math.random() - 0.2
                    }
                }));
            }, 250);
        });
    </script>
@endsection
