@extends('layouts.app')

@section('title', 'Buat Event Baru')

@section('content')
<div class="container" style="max-width: 800px; margin-top: 40px; margin-bottom: 60px;">

    <!-- Header -->
    <div style="margin-bottom: 32px;">
        <a href="{{ route('admin.dashboard') }}" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: var(--text-muted); font-weight: 600; margin-bottom: 16px; transition: color 0.2s;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--text-muted)'">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Dashboard
        </a>
        <h1 style="font-size: 28px; font-weight: 800; color: var(--text-main);">Buat Event Baru</h1>
        <p style="color: var(--text-muted); margin-top: 4px;">Isi detail informasi event yang akan Anda selenggarakan.</p>
    </div>

    <!-- Form Card -->
    <div style="background: #fff; border-radius: 24px; padding: 40px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); border: 1px solid var(--border-color);">

        <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px; color: var(--text-main);">Judul Event <span style="color: #EF4444;">*</span></label>
                <input type="text" name="title" required style="width: 100%; padding: 14px; border: 2px solid var(--border-color); border-radius: 10px; font-family: inherit; font-size: 15px; transition: border 0.2s;" placeholder="Contoh: Seminar Teknologi 2024" onfocus="this.style.borderColor='#4F46E5'; this.style.outline='none';">
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px; color: var(--text-main);">Deskripsi Event <span style="color: #EF4444;">*</span></label>
                <textarea name="description" rows="4" required style="width: 100%; padding: 14px; border: 2px solid var(--border-color); border-radius: 10px; font-family: inherit; font-size: 15px; transition: border 0.2s; resize: vertical;" placeholder="Jelaskan detail acara, pembicara, dll..." onfocus="this.style.borderColor='#4F46E5'; this.style.outline='none';"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
                <div>
                    <label style="display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px; color: var(--text-main);">Lokasi <span style="color: #EF4444;">*</span></label>
                    <input type="text" name="location" required style="width: 100%; padding: 14px; border: 2px solid var(--border-color); border-radius: 10px; font-family: inherit; font-size: 15px; transition: border 0.2s;" placeholder="Contoh: Aula Utama Kampus" onfocus="this.style.borderColor='#4F46E5'; this.style.outline='none';">
                </div>
                <div>
                    <label style="display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px; color: var(--text-main);">Kuota Peserta <span style="color: #EF4444;">*</span></label>
                    <input type="number" name="quota" value="100" min="1" required style="width: 100%; padding: 14px; border: 2px solid var(--border-color); border-radius: 10px; font-family: inherit; font-size: 15px; transition: border 0.2s;" onfocus="this.style.borderColor='#4F46E5'; this.style.outline='none';">
                </div>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px; color: var(--text-main);">Tanggal & Waktu <span style="color: #EF4444;">*</span></label>
                <input type="datetime-local" name="event_date" required style="width: 100%; padding: 14px; border: 2px solid var(--border-color); border-radius: 10px; font-family: inherit; font-size: 15px; transition: border 0.2s;" onfocus="this.style.borderColor='#4F46E5'; this.style.outline='none';">
            </div>

            <div style="margin-bottom: 32px;">
                <label style="display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px; color: var(--text-main);">Poster Event <span style="color: var(--text-muted); font-weight: 500;">(Opsional)</span></label>
                <div style="border: 2px dashed var(--border-color); border-radius: 12px; padding: 24px; text-align: center; background: #F8FAFC; transition: all 0.2s;" onmouseover="this.style.borderColor='#4F46E5'; this.style.background='#EEF2FF'" onmouseout="this.style.borderColor='var(--border-color)'; this.style.background='#F8FAFC'">
                    <input type="file" name="poster" accept="image/*" style="width: 100%; font-family: inherit; cursor: pointer;">
                    <p style="font-size: 12px; color: var(--text-muted); margin-top: 8px;">Format: JPG, PNG, WEBP. Maks 2MB.</p>
                </div>
            </div>

            <div style="display: flex; gap: 16px; justify-content: flex-end; border-top: 1px solid var(--border-color); padding-top: 24px;">
                <a href="{{ route('admin.dashboard') }}" class="btn" style="background: #fff; color: var(--text-main); border: 2px solid var(--border-color); box-shadow: none;">Batal</a>
                <button type="submit" class="btn">Simpan & Publikasikan Event</button>
            </div>
        </form>
    </div>
</div>
@endsection
