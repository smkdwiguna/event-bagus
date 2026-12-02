@extends('layouts.app')

@section('title', 'Scan QR Code')

@section('content')
    <div class="container" style="max-width: 700px; margin-top: 40px; margin-bottom: 60px;">

        <div style="text-align: center; margin-bottom: 32px;">
            <h1 style="font-size: 28px; font-weight: 800; color: var(--text-main); font-family: 'Oswald';">SCAN TIKET
                KEHADIRAN</h1>
            <p style="color: var(--text-muted); margin-top: 8px;">Arahkan QR Code tamu ke kamera, atau masukkan kode secara
                manual.</p>
        </div>

        <div
            style="background: #fff; border-radius: 24px; padding: 32px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05); border: 1px solid var(--border-color);">

            <!-- Area Tombol -->
            <div style="display: flex; gap: 12px; margin-bottom: 24px;">
                <button id="startBtn" class="btn" style="flex: 1; padding: 16px; font-size: 16px;">
                    <svg width="20" height="20" ...>...</svg> Nyalakan Kamera
                </button>

                <!-- FITUR BARU: Tombol Fullscreen -->
                <button id="fullscreenBtn" class="btn" style="background: #4B5563; padding: 16px; display: none;"
                    onclick="toggleFullscreen()">
                    🔍 Perbesar
                </button>
            </div>

            <!-- Area Kamera -->
            <div id="reader"
                style="display: none; border-radius: 16px; overflow: hidden; border: 4px solid #EEF2FF; margin-bottom: 24px;">
            </div>

            <!-- Loading Spinner -->
            <div id="loading" style="display: none; text-align: center; margin-bottom: 24px;">
                <div
                    style="display: inline-block; width: 40px; height: 40px; border: 4px solid #E5E7EB; border-top-color: var(--primary); border-radius: 50%; animation: spin 1s linear infinite;">
                </div>
                <p style="color: var(--text-muted); margin-top: 12px; font-weight: 600;">Memvalidasi tiket...</p>
            </div>

            <!-- Hasil Scan -->
            <div id="result"
                style="display: none; padding: 24px; border-radius: 16px; text-align: center; font-weight: 700; font-size: 18px; margin-bottom: 24px; transition: all 0.3s;">
            </div>

            <!-- Form Manual -->
            <div style="background: #F8FAFC; padding: 24px; border-radius: 16px; border: 1px solid var(--border-color);">
                <label
                    style="display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px; color: var(--text-main);">Input
                    Kode Manual</label>
                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 12px;">Gunakan ini jika kamera
                    bermasalah.</p>
                <div style="display: flex; gap: 12px;">
                    <input type="text" id="manualToken" placeholder="Contoh: EVT-1-12345..."
                        style="flex: 1; padding: 14px; border: 2px solid var(--border-color); border-radius: 10px; font-family: inherit; font-size: 15px;"
                        onfocus="this.style.borderColor='#4F46E5'; this.style.outline='none';">
                    <button id="validateBtn" class="btn" style="padding: 0 24px;">Validasi</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>

    <!-- Panggil Library Scanner -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        let html5QrCode;
        const resultEl = document.getElementById('result');
        const loadingEl = document.getElementById('loading');

        function showResult(success, message) {
            resultEl.style.display = 'block';
            if (success) {
                resultEl.style.background = '#D1FAE5';
                resultEl.style.color = '#065F46';
                resultEl.style.border = '1px solid #10B981';
                resultEl.innerHTML = `✅ <br>${message}`;
            } else {
                resultEl.style.background = '#FEE2E2';
                resultEl.style.color = '#991B1B';
                resultEl.style.border = '1px solid #EF4444';
                resultEl.innerHTML = `❌ <br>${message}`;
            }
            setTimeout(() => resultEl.style.display = 'none', 5000);
        }

        async function submitToken(token) {
            if (!token) return;

            // Tampilkan loading, sembunyikan hasil sebelumnya
            loadingEl.style.display = 'block';
            resultEl.style.display = 'none';

            try {
                const res = await fetch('{{ route('admin.scan.validate') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        token: token
                    })
                });
                const data = await res.json();
                showResult(data.success, data.message);
            } catch (e) {
                showResult(false, 'Gagal terhubung ke server. Cek koneksi.');
            } finally {
                // Sembunyikan loading
                loadingEl.style.display = 'none';
            }
        }

        // Event Listener untuk Tombol Validasi Manual
        document.getElementById('validateBtn').addEventListener('click', function(e) {
            e.preventDefault(); // Mencegah form ter-submit
            const token = document.getElementById('manualToken').value;
            submitToken(token);
        });

        // Event Listener untuk Tombol Nyalakan Kamera
        document.getElementById('startBtn').addEventListener('click', async function() {
            document.getElementById('reader').style.display = 'block';
            this.style.display = 'none';

            html5QrCode = new Html5Qrcode("reader");
            try {
                await html5QrCode.start({
                        facingMode: "environment"
                    }, {
                        fps: 10,
                        qrbox: {
                            width: 250,
                            height: 250
                        }
                    },
                    async (decodedText) => {
                            await submitToken(decodedText);
                            await html5QrCode.pause();
                            setTimeout(() => html5QrCode.resume(), 3000);
                        },
                        () => {} // Callback error diabaikan
                );
            } catch (err) {
                alert('Gagal akses kamera: ' + err);
                document.getElementById('reader').style.display = 'none';
                this.style.display = 'block';
            }
        });

            function toggleFullscreen() {
        const reader = document.getElementById('reader');
        if (!document.fullscreenElement) {
            if (reader.requestFullscreen) {
                reader.requestFullscreen();
            } else if (reader.webkitRequestFullscreen) { /* Safari */
                reader.webkitRequestFullscreen();
            } else if (reader.msRequestFullscreen) { /* IE11 */
                reader.msRequestFullscreen();
            }
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            }
        }
    }

    // Tampilkan tombol fullscreen saat kamera menyala
    document.getElementById('startBtn').addEventListener('click', function() {
        document.getElementById('fullscreenBtn').style.display = 'block';
    });
    </script>
@endsection
