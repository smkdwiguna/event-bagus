@extends('layouts.app')

@section('title', 'Lupa Password')

@section('content')
<div style="display: flex; align-items: center; justify-content: center; min-height: 70vh; padding: 20px; background: #F3F4F6;">
    <div style="background: #fff; padding: 40px; border-radius: 8px; width: 100%; max-width: 440px; border-top: 4px solid var(--primary); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
        <h1 style="font-size: 24px; font-weight: 800; text-align: center; margin-bottom: 8px;">Lupa Password?</h1>
        <p style="color: var(--text-muted); text-align: center; font-size: 14px; margin-bottom: 24px;">Masukkan email Anda, kami akan mengirimkan link reset password.</p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px;">Email Admin</label>
                <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;" placeholder="admin@event.com">
            </div>
            <button type="submit" class="btn" style="width: 100%; padding: 14px;">Kirim Link Reset</button>
            <div style="text-align: center; margin-top: 16px;">
                <a href="{{ route('admin.login') }}" style="color: var(--primary); text-decoration: none; font-size: 14px; font-weight: 600;">Kembali ke Login</a>
            </div>
        </form>
    </div>
</div>
@endsection
