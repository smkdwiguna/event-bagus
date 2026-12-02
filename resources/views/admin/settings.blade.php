@extends('layouts.app')

@section('title', 'Pengaturan Akun')

@section('content')
    <div class="container" style="max-width: 600px; margin-top: 40px; margin-bottom: 60px;">
        <div style="margin-bottom: 32px;">
            <a href="{{ route('admin.dashboard') }}"
                style="text-decoration: none; color: var(--text-muted); font-weight: 600;">&larr; Kembali ke Dashboard</a>
            <h1 style="font-size: 28px; font-weight: 800; margin-top: 16px;">Pengaturan Akun</h1>
        </div>

        <div style="background: #fff; padding: 32px; border-radius: 8px; border: 1px solid var(--border-color);">
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf

                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 700; margin-bottom: 8px;">Password Saat Ini</label>
                    <input type="password" name="current_password" required
                        style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
                </div>

                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 700; margin-bottom: 8px;">Password Baru</label>
                    <input type="password" name="new_password" required
                        style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
                </div>

                <div style="margin-bottom: 32px;">
                    <label style="display: block; font-weight: 700; margin-bottom: 8px;">Konfirmasi Password Baru</label>
                    <input type="password" name="new_password_confirmation" required
                        style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
                </div>

                <button type="submit" class="btn" style="width: 100%; padding: 14px;">Simpan Perubahan</button>
            </form>

            <div
                style="background: #fff; padding: 32px; border-radius: 8px; border: 1px solid var(--border-color); margin-top: 24px;">
                <h3 style="font-size: 18px; margin-bottom: 16px; font-family: 'Oswald';">Identitas Website</h3>
                <form method="POST" action="{{ route('admin.settings.app') }}">
                    @csrf
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-weight: 700; margin-bottom: 8px;">Nama Website</label>
                        <input type="text" name="app_name"
                            value="{{ \Illuminate\Support\Facades\DB::table('settings')->where('key', 'app_name')->value('value') ?? 'EVENTWEB' }}"
                            required
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
                    </div>
                    <div style="margin-bottom: 24px;">
                        <label style="display: block; font-weight: 700; margin-bottom: 8px;">Tagline Singkat</label>
                        <input type="text" name="app_tagline"
                            value="{{ \Illuminate\Support\Facades\DB::table('settings')->where('key', 'app_tagline')->value('value') ?? 'Pusat Informasi & Tiket Event Indonesia' }}"
                            required
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
                    </div>
                    <button type="submit" class="btn" style="width: 100%; padding: 14px; background: #10B981;">Simpan
                        Identitas</button>
                </form>
            </div>
        </div>
    </div>
@endsection
