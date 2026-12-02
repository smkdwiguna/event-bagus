@extends('layouts.app')

@section('title', 'Kirim Pengumuman')

@section('content')
<div class="container" style="max-width: 700px; margin-top: 40px; margin-bottom: 60px;">
    <div style="margin-bottom: 32px;">
        <a href="{{ route('admin.registrations', $event->id) }}" style="text-decoration: none; color: var(--text-muted); font-weight: 600;">&larr; Kembali ke Daftar Peserta</a>
        <h1 style="font-size: 28px; font-weight: 800; margin-top: 16px;">Kirim Pengumuman</h1>
        <p style="color: var(--text-muted);">Event: <strong>{{ $event->title }}</strong></p>
    </div>

    <div style="background: #fff; padding: 32px; border-radius: 8px; border: 1px solid var(--border-color);">
        <form method="POST" action="{{ route('admin.events.broadcast.send', $event->id) }}">
            @csrf
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 700; margin-bottom: 8px;">Subjek Email</label>
                <input type="text" name="subject" required placeholder="Contoh: Info Penting Mengenai Acara" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
            </div>
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 700; margin-bottom: 8px;">Isi Pesan</label>
                <textarea name="message" rows="6" required placeholder="Tulis pengumuman di sini..." style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; font-family: inherit;"></textarea>
            </div>
            <button type="submit" class="btn" style="width: 100%; padding: 14px;" onclick="this.innerHTML='Mengirim...'">📢 Kirim ke Semua Peserta</button>
        </form>
    </div>
</div>
@endsection
