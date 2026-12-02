@extends('layouts.app')

@section('title', 'Daftar Peserta - ' . $event->title)

@section('content')
    <div class="container" style="margin-top: 40px; margin-bottom: 60px;">

        <div style="margin-bottom: 32px;">
            <a href="{{ route('admin.dashboard') }}"
                style="text-decoration: none; color: var(--text-muted); font-weight: 600;">&larr; Kembali ke Dashboard</a>
            <h1 style="font-size: 28px; font-weight: 800; color: var(--text-main); margin-top: 16px;">Daftar Peserta</h1>
            <p style="color: var(--text-muted); margin-top: 4px;">Event: <strong
                    style="color: var(--primary);">{{ $event->title }}</strong></p>
        </div>

        <div style="background: #fff; border-radius: 8px; border: 1px solid var(--border-color); overflow: hidden;">

            <!-- Info Bar & Action -->
            <div
                style="background: #F9FAFB; padding: 20px 24px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div style="font-weight: 600; color: var(--text-main);">Total: {{ $registrations->count() }} Pendaftar</div>

                <div style="display: flex; gap: 12px;">
                    <!-- Fitur Pencarian -->
                    <form method="GET" action="{{ route('admin.registrations', $event->id) }}"
                        style="display: flex; gap: 8px;">
                        <input type="text" name="search" placeholder="Cari nama/email..."
                            style="padding: 8px 12px; border: 1px solid var(--border-color); border-radius: 4px;">
                        <button type="submit" class="btn btn-sm" style="background: #4B5563;">Cari</button>
                    </form>

                    <!-- Fitur Export -->
                    <a href="{{ route('admin.events.broadcast', $event->id) }}" class="btn btn-sm"
                        style="background: #8B5CF6;">📢 Broadcast Email</a>
                    <a href="{{ route('admin.export', $event->id) }}" class="btn btn-sm" style="background: #059669;">⬇
                        Download Excel (CSV)</a>
                    <a href="{{ route('admin.export.pdf', $event->id) }}" class="btn btn-sm" style="background: #DC2626;">🖨
                        Cetak PDF</a>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: #fff;">
                            <th
                                style="padding: 16px 24px; font-size: 13px; color: var(--text-muted); border-bottom: 2px solid var(--border-color);">
                                Nama Tamu</th>
                            <th
                                style="padding: 16px 24px; font-size: 13px; color: var(--text-muted); border-bottom: 2px solid var(--border-color);">
                                Email</th>
                            <th
                                style="padding: 16px 24px; font-size: 13px; color: var(--text-muted); border-bottom: 2px solid var(--border-color);">
                                Status</th>
                            <th
                                style="padding: 16px 24px; font-size: 13px; color: var(--text-muted); border-bottom: 2px solid var(--border-color);">
                                Waktu Hadir</th>
                            <th
                                style="padding: 16px 24px; font-size: 13px; color: var(--text-muted); border-bottom: 2px solid var(--border-color); text-align: right;">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $reg)
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 16px 24px; font-weight: 600; color: var(--text-main);">
                                    {{ $reg->guest_name }}</td>
                                <td style="padding: 16px 24px; color: var(--text-muted); font-size: 14px;">
                                    {{ $reg->guest_email }}
                                    <br>
                                    <!-- TOMBOL COPY KODE -->
                                    <button onclick="copyToClipboard('{{ $reg->qr_token }}')"
                                        style="margin-top: 4px; background: none; border: none; color: #3B82F6; cursor: pointer; font-size: 12px; font-weight: 600; text-decoration: underline;">
                                        Salin Kode QR
                                    </button>
                                </td>
                                <td style="padding: 16px 24px;">
                                    @if ($reg->status === 'attended')
                                        <span
                                            style="background: #D1FAE5; color: #065F46; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 700;">✓
                                            Hadir</span>
                                    @else
                                        <span
                                            style="background: #FEF3C7; color: #92400E; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 700;">⏳
                                            Belum</span>
                                    @endif
                                </td>
                                <td style="padding: 16px 24px; color: var(--text-muted); font-size: 14px;">
                                    {{ $reg->attended_at ? $reg->attended_at->format('d M Y, H:i') : '-' }}
                                </td>
                                <td
                                    style="padding: 16px 24px; text-align: right; display: flex; gap: 8px; justify-content: flex-end;">

                                    <!-- TOMBOL CHECK-IN CEPAT (Hanya muncul jika belum hadir) -->
                                    @if ($reg->status !== 'attended')
                                        <form action="{{ route('admin.registrations.checkin', $reg->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm"
                                                style="background: #10B981; color: white;" title="Tandai Hadir">✓
                                                Hadir</button>
                                        </form>
                                    @endif

                                    <!-- Tombol Resend Email -->
                                    <form action="{{ route('admin.registrations.resend', $reg->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm" style="background: #3B82F6;"
                                            title="Kirim Ulang Email">✉ Resend</button>
                                    </form>

                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('admin.registrations.destroy', $reg->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus peserta ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-red">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"
                                    style="text-align: center; padding: 60px 20px; color: var(--text-muted);">
                                    <h3 style="font-weight: 600; color: var(--text-main);">Data tidak ditemukan</h3>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Paginasi -->
            <div style="padding: 24px; background: #F9FAFB; border-top: 1px solid var(--border-color);">
                {{ $registrations->links('pagination::tailwind') }}
            </div>
        </div>
    </div>

    <script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            // Tampilkan notifikasi toast jika fungsi showToast tersedia di layout
            if (typeof showToast === 'function') {
                showToast("Kode QR berhasil disalin!", "success");
            } else {
                alert("Kode berhasil disalin: " + text);
            }
        }).catch(err => {
            alert("Gagal menyalin kode: " + err);
        });
    }
</script>
@endsection
