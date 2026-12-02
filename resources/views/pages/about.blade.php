@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div style="background: #fff; border-radius: 8px; padding: 48px; border: 1px solid var(--border-color); margin-top: 24px; margin-bottom: 60px; max-width: 900px; margin-left: auto; margin-right: auto;">
    <h1 style="font-family: 'Oswald'; font-size: 36px; color: var(--primary); margin-bottom: 24px;">TENTANG EVENTWEB</h1>

    <p style="font-size: 16px; line-height: 1.8; color: var(--text-muted); margin-bottom: 24px;">
        <strong>EventWeb Indonesia</strong> adalah platform manajemen event modern yang dirancang untuk memudahkan penyelenggara dan peserta dalam mengelola acara. Kami percaya bahwa proses pendaftaran event haruslah cepat, aman, dan tanpa hambatan.
    </p>

    <p style="font-size: 16px; line-height: 1.8; color: var(--text-muted); margin-bottom: 24px;">
        Dengan teknologi <strong>QR Code eksklusif</strong> yang dikirim langsung ke email peserta, kami meminimalisir antrean panjang di pintu masuk acara. Admin cukup memindai QR Code, dan kehadiran peserta langsung tercatat secara <em>real-time</em>.
    </p>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 48px;">
        <div style="background: #F9FAFB; padding: 24px; border-radius: 8px; border: 1px solid var(--border-color);">
            <h3 style="font-family: 'Oswald'; font-size: 20px; margin-bottom: 8px;">Visi Kami</h3>
            <p style="color: var(--text-muted); font-size: 14px;">Menjadi platform pendaftaran event nomor 1 di Indonesia yang bebas dari kerumitan administrasi manual.</p>
        </div>
        <div style="background: #F9FAFB; padding: 24px; border-radius: 8px; border: 1px solid var(--border-color);">
            <h3 style="font-family: 'Oswald'; font-size: 20px; margin-bottom: 8px;">Misi Kami</h3>
            <p style="color: var(--text-muted); font-size: 14px;">Menyediakan sistem tiket digital (E-Ticket) dan verifikasi kehadiran yang instan, akurat, dan ramah lingkungan.</p>
        </div>
    </div>
</div>
@endsection
