@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div style="display: flex; align-items: center; justify-content: center; min-height: 70vh; padding: 20px; background: #F3F4F6;">
    <div style="background: #fff; padding: 40px; border-radius: 8px; width: 100%; max-width: 440px; border-top: 4px solid var(--primary); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
        <h1 style="font-size: 24px; font-weight: 800; text-align: center; margin-bottom: 24px;">Buat Password Baru</h1>

        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px;">Email Admin</label>
                <input type="email" name="email" value="{{ old('email', $request->email) }}" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px;">Password Baru</label>
                <input type="password" name="password" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px;">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
            </div>

            <button type="submit" class="btn" style="width: 100%; padding: 14px;">Simpan Password Baru</button>
        </form>
    </div>
</div>
@endsection
