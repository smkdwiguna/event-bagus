@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="container" style="margin-top: 24px; margin-bottom: 60px;">

        <!-- Header -->
        <div
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; background: #fff; padding: 24px; border: 1px solid var(--border-color); border-left: 4px solid var(--primary);">
            <div>
                <h1 style="font-size: 24px; margin-bottom: 4px;">Dashboard Pengelola</h1>
                <p style="color: var(--text-muted); font-size: 14px;">Selamat datang kembali,
                    <strong>{{ auth()->user()->name }}</strong>
                </p>
            </div>
            <div style="display: flex; gap: 12px;">

                <a href="{{ route('admin.backup') }}" class="btn btn-sm" data-tooltip="Unduh Backup Database" style="...">💾
                    Backup DB</a>
                <a href="{{ route('admin.clear.cache') }}" class="btn btn-sm" data-tooltip="Bersihkan Cache Aplikasi"
                    style="...">⚡ Clear Cache</a>

                <!-- Tombol Reset Data -->
                <form method="POST" action="{{ route('admin.reset.demo') }}"
                    onsubmit="return confirm('⚠️ HATI-HATI: Semua data Event dan Peserta akan dihapus permanen. Lanjutkan?');">
                    @csrf
                    <button type="submit" class="btn btn-sm" style="background: #F59E0B; color: white;">🧹 Reset
                        Data</button>
                </form>
            </div>
        </div>

        <!-- Statistik -->
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 32px;">
            <div
                style="background: #fff; padding: 24px; border: 1px solid var(--border-color); border-bottom: 4px solid #1E3A8A;">
                <p style="font-size: 13px; font-weight: 600; color: var(--text-muted); text-transform: uppercase;">Total
                    Event</p>
                <h3 id="totalEvent" style="font-size: 36px; font-family: 'Oswald'; color: #1E3A8A;">0</h3>
            </div>
            <div
                style="background: #fff; padding: 24px; border: 1px solid var(--border-color); border-bottom: 4px solid #F59E0B;">
                <p style="font-size: 13px; font-weight: 600; color: var(--text-muted); text-transform: uppercase;">Total
                    Pendaftar</p>
                <h3 id="totalPendaftar" style="font-size: 36px; font-family: 'Oswald'; color: #F59E0B;">0</h3>
            </div>
            <div
                style="background: #fff; padding: 24px; border: 1px solid var(--border-color); border-bottom: 4px solid #10B981;">
                <p style="font-size: 13px; font-weight: 600; color: var(--text-muted); text-transform: uppercase;">Tamu
                    Hadir</p>
                <h3 id="totalHadir" style="font-size: 36px; font-family: 'Oswald'; color: #10B981;">0</h3>
            </div>
        </div>

        <!-- FITUR BARU: Event Terpopuler -->
        <div
            style="background: #fff; padding: 24px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 32px;">
            <h3 style="font-size: 18px; margin-bottom: 16px; font-family: 'Oswald';">🔥 3 Event Terpopuler</h3>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
                @foreach ($popularEvents as $pop)
                    <div
                        style="background: #F9FAFB; padding: 16px; border-radius: 8px; border: 1px solid var(--border-color);">
                        <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Pendaftar: <strong
                                style="color: var(--primary);">{{ $pop->registrations_count }} Orang</strong></div>
                        <h4 style="font-size: 15px; font-weight: 700; margin-bottom: 8px; color: var(--text-main);">
                            {{ Str::limit($pop->title, 30) }}</h4>
                        <div style="font-size: 12px; color: var(--text-muted);">📅 {{ $pop->event_date->format('d M Y') }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- FITUR BARU: Grafik Tren Pendaftaran -->
        <div
            style="background: #fff; padding: 24px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 32px;">
            <h3 style="font-size: 18px; margin-bottom: 16px; font-family: 'Oswald';">Tren Pendaftaran (7 Hari Terakhir)</h3>
            <canvas id="trendChart" height="80"></canvas>
        </div>

        <!-- FITUR BARU: Grafik Pendaftaran -->
        <div
            style="background: #fff; padding: 24px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 32px;">
            <h3 style="font-size: 18px; margin-bottom: 16px; font-family: 'Oswald';">Grafik Pendaftar per Event</h3>
            <canvas id="eventChart" height="80"></canvas>
        </div>

        <!-- Grafik Kehadiran -->
        <div
            style="background: #fff; padding: 24px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 32px; display: flex; justify-content: center;">
            <div style="width: 300px;">
                <h3 style="font-size: 18px; margin-bottom: 16px; font-family: 'Oswald'; text-align: center;">Rasio Kehadiran
                </h3>
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>

        <!-- Action Bar -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <div style="display: flex; gap: 16px;">
                <a href="{{ route('admin.events.create') }}" class="btn">+ Buat Event Baru</a>
                <a href="{{ route('admin.scan') }}" class="btn btn-green">📷 Buka Scanner QR</a>
            </div>

            <form method="GET" action="{{ route('admin.dashboard') }}" style="display: flex; gap: 8px;">
                <input type="text" name="search" placeholder="Cari event..."
                    style="padding: 8px 12px; border: 1px solid var(--border-color); border-radius: 4px;">
                <button type="submit" class="btn btn-sm">Cari</button>
            </form>
        </div>

        <!-- Tabel Event -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Judul Event</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Kuota</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td><strong style="color: var(--text-main); font-size: 15px;">{{ $event->title }}</strong></td>
                            <td style="color: var(--text-muted);">{{ $event->event_date->format('d M Y, H:i') }}</td>
                            <td style="color: var(--text-muted);">{{ $event->location }}</td>
                            <td>
                                @php
                                    $terisi = $event->registrations()->count();
                                @endphp
                                <span
                                    style="background: {{ $terisi >= $event->quota ? '#FEE2E2' : '#F3F4F6' }}; color: {{ $terisi >= $event->quota ? '#B91C1C' : '#4B5563' }}; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 700;">
                                    {{ $terisi }} / {{ $event->quota }}
                                </span>
                            </td>
                            <td style="text-align: right; display: flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('admin.registrations', $event->id) }}" class="btn btn-sm"
                                    style="background: #E0F2FE; color: #0369A1;">Peserta</a>
                                <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-sm"
                                    style="background: #FEF3C7; color: #B45309;">Edit</a>

                                <form action="{{ route('admin.events.toggle_close', $event->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm"
                                        style="background: {{ $event->is_closed ? '#10B981' : '#6B7280' }}; color: white;">
                                        {{ $event->is_closed ? 'Buka Pendaftaran' : 'Tutup Pendaftaran' }}
                                    </button>
                                </form>

                                <form id="delete-form-{{ $event->id }}"
                                    action="{{ route('admin.events.destroy', $event->id) }}" method="POST"
                                    style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-red"
                                        onclick="confirmDelete({{ $event->id }})">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">Belum
                                ada event atau event tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.send.reminders') }}"
        onsubmit="return confirm('Kirim email pengingat ke semua peserta acara besok?');">
        @csrf
        <button type="submit" class="btn" style="background: #F59E0B;">🔔 Kirim Reminder H-1</button>
    </form>

    <!-- Script Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('eventChart').getContext('2d');

        // Data dari Laravel dikirim ke Javascript
        const eventLabels = {!! json_encode($events->pluck('title')) !!};
        const eventData = {!! json_encode(
            $events->map(function ($e) {
                return $e->registrations->count();
            }),
        ) !!};

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: eventLabels,
                datasets: [{
                    label: 'Jumlah Pendaftar',
                    data: eventData,
                    backgroundColor: '#B91C1C',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Grafik Lingkaran Kehadiran
        const ctx2 = document.getElementById('attendanceChart').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Hadir', 'Belum Hadir'],
                datasets: [{
                    data: [{{ $totalAttended }}, {{ $totalReg - $totalAttended }}],
                    backgroundColor: ['#10B981', '#E5E7EB'],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Semua data peserta di event ini akan ikut terhapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC2626',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>

    <script>
        // Fungsi Animasi Counter Up
        function animateValue(id, start, end, duration) {
            if (start === end) return;
            var range = end - start;
            var current = start;
            var increment = end > start ? 1 : -1;
            var stepTime = Math.abs(Math.floor(duration / range));
            var obj = document.getElementById(id);
            var timer = setInterval(function() {
                current += increment;
                obj.innerHTML = current;
                if (current == end) {
                    clearInterval(timer);
                }
            }, stepTime);
        }

        // Jalankan saat halaman dimuat
        document.addEventListener("DOMContentLoaded", function() {
            animateValue("totalEvent", 0, {{ $events->count() }}, 1000);
            animateValue("totalPendaftar", 0, {{ $totalReg }}, 1000);
            animateValue("totalHadir", 0, {{ $totalAttended }}, 1000);
        });

        // Grafik Garis Tren Pendaftaran
        const ctxTrend = document.getElementById('trendChart').getContext('2d');
        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartDates) !!},
                datasets: [{
                    label: 'Jumlah Pendaftar',
                    data: {!! json_encode($chartCounts) !!},
                    borderColor: '#B91C1C',
                    backgroundColor: 'rgba(185, 28, 28, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4 // Membuat garis melengkung halus
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
@endsection
