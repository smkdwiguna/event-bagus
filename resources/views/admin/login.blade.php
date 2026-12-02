@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')
    <div
        style="display: flex; align-items: center; justify-content: center; min-height: calc(100vh - 80px); padding: 20px; background: #F8FAFC;">
        <div
            style="background: #fff; padding: 48px; border-radius: 24px; width: 100%; max-width: 440px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); border: 1px solid var(--border-color);">

            <div style="text-align: center; margin-bottom: 32px;">
                <div
                    style="width: 64px; height: 64px; background: #EEF2FF; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <svg width="32" height="32" fill="none" stroke="#4F46E5" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                        </path>
                    </svg>
                </div>
                <h1 style="font-size: 24px; font-weight: 800; color: var(--text-main);">Selamat Datang Kembali</h1>
                <p style="color: var(--text-muted); margin-top: 8px; font-size: 14px;">Masuk ke dashboard pengelola event.
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-error" style="font-size: 14px; margin-bottom: 24px;">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <div style="margin-bottom: 20px;">
                    <label
                        style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 8px; color: var(--text-main);">Alamat
                        Email</label>
                    <input type="email" name="email" required
                        style="width: 100%; padding: 14px; border: 2px solid var(--border-color); border-radius: 10px; font-family: inherit; font-size: 15px; transition: border 0.2s;"
                        placeholder="admin@event.com"
                        onfocus="this.style.borderColor='#4F46E5'; this.style.outline='none';">
                </div>
                <div style="margin-bottom: 28px; position: relative;">
                    <label
                        style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 8px; color: var(--text-main);">Kata
                        Sandi</label>
                    <input type="password" id="password" name="password" required
                        style="width: 100%; padding: 14px; border: 2px solid var(--border-color); border-radius: 10px; font-family: inherit; font-size: 15px; transition: border 0.2s;"
                        placeholder="••••••••">
                    <!-- Ikon Mata -->
                    <span onclick="togglePassword()"
                        style="position: absolute; right: 16px; top: 42px; cursor: pointer; color: var(--text-muted);">👁️</span>
                </div>
                <button type="submit" class="btn" style="width: 100%; padding: 14px; font-size: 16px;">Masuk ke
                    Dashboard</button>
            </form>

            <div style="text-align: center; margin-top: 16px;">
                <a href="{{ route('password.request') }}"
                    style="color: var(--primary); text-decoration: none; font-size: 14px; font-weight: 600;">Lupa
                    Password?</a>
            </div>

            <div
                style="text-align: center; margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--border-color);">
                <p style="font-size: 13px; color: var(--text-muted);">Akun Demo:<br> <strong>admin@event.com</strong> /
                    <strong>admin123</strong>
                </p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            var x = document.getElementById("password");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
    </script>
@endsection
