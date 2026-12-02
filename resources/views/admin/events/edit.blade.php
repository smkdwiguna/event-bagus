@extends('layouts.app')

@section('title', 'Edit Event')

@section('content')
<div class="container" style="max-width: 800px; margin-top: 40px; margin-bottom: 60px;">
    <div style="margin-bottom: 32px;">
        <a href="{{ route('admin.dashboard') }}" style="text-decoration: none; color: var(--text-muted); font-weight: 600;">&larr; Kembali ke Dashboard</a>
        <h1 style="font-size: 28px; font-weight: 800; margin-top: 16px;">Edit Event</h1>
    </div>

    <div style="background: #fff; border-radius: 8px; padding: 32px; border: 1px solid var(--border-color);">
        <form method="POST" action="{{ route('admin.events.update', $event->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT') <!-- Wajib untuk update -->

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 700; margin-bottom: 8px;">Judul Event</label>
                <input type="text" name="title" value="{{ $event->title }}" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 700; margin-bottom: 8px;">Deskripsi</label>
                <textarea name="description" rows="4" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">{{ $event->description }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
                <div>
                    <label style="display: block; font-weight: 700; margin-bottom: 8px;">Lokasi</label>
                    <input type="text" name="location" value="{{ $event->location }}" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 700; margin-bottom: 8px;">Kuota</label>
                    <input type="number" name="quota" value="{{ $event->quota }}" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
                </div>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 700; margin-bottom: 8px;">Tanggal & Waktu</label>
                <input type="datetime-local" name="event_date" value="{{ $event->event_date->format('Y-m-d\TH:i') }}" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
            </div>

            <div style="margin-bottom: 32px;">
                <label style="display: block; font-weight: 700; margin-bottom: 8px;">Poster (Biarkan kosong jika tidak ingin ganti)</label>
                @if($event->poster)
                    <img src="{{ Storage::url($event->poster) }}" alt="Poster" style="height: 100px; border-radius: 6px; margin-bottom: 12px; display: block;">
                @endif
                <input type="file" name="poster" accept="image/*" style="width: 100%;">
            </div>

            <div style="display: flex; gap: 16px; justify-content: flex-end; border-top: 1px solid var(--border-color); padding-top: 24px;">
                <a href="{{ route('admin.dashboard') }}" class="btn" style="background: #fff; color: var(--text-main); border: 1px solid var(--border-color);">Batal</a>
                <button type="submit" class="btn">Update Event</button>
            </div>
        </form>
    </div>
</div>
@endsection
