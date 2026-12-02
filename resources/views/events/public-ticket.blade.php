@extends('layouts.app')

@section('title', 'E-Tiket - ' . $registration->event->title)

@section('content')
<div class="container" style="max-width: 500px; margin-top: 40px; margin-bottom: 60px;">
    <div style="background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border: 1px solid var(--border-color);">

        <!-- Header Tiket -->
        <div style="background: #111827; color: white; padding: 24px; text-align: center;">
            <h3 style="font-family: 'Oswald'; font-size: 24px; margin-bottom: 4px;">E-TIKET RESMI</h3>
            <p style="color: #9CA3AF; font-size: 12px;">EventWeb Indonesia</p>
        </div>

        <!-- Body Tiket -->
        <div style="padding: 32px; text-align: center;">
            <h2 style="font-size: 22px; font-weight: 800; color: var(--primary); text-transform: uppercase; margin-bottom: 24px;">{{ $registration->event->title }}</h2>

            <div style="text-align: left; font-size: 14px; margin-bottom: 24px;">
                <p style="margin-bottom: 8px;"><strong>Nama:</strong> {{ $registration->guest_name }}</p>
                <p style="margin-bottom: 8px;"><strong>Email:</strong> {{ $registration->guest_email }}</p>
                <p style="margin-bottom: 8px;"><strong>Tanggal:</strong> {{ $registration->event->event_date->format('d F Y, H:i') }} WIB</p>
                <p style="margin-bottom: 8px;"><strong>Lokasi:</strong> {{ $registration->event->location }}</p>
            </div>

            <div style="border-top: 2px dashed #E5E7EB; border-bottom: 2px dashed #E5E7EB; padding: 24px 0; margin-bottom: 24px;">
                <img src="data:image/svg+xml;base64,{{ $qrImage }}" width="200" alt="QR Code">
                <br>
                <div style="font-family: monospace; background: #F3F4F6; padding: 8px 16px; border-radius: 4px; display: inline-block; margin-top: 12px; font-weight: bold; font-size: 14px;">
                    {{ $registration->qr_token }}
                </div>
            </div>

            @if($registration->status === 'attended')
                <div style="background: #D1FAE5; color: #065F46; padding: 12px; border-radius: 8px; font-weight: 700;">
                    ✓ SUDAH HADIR
                </div>
            @else
                <a href="{{ route('events.download_ticket', $registration->qr_token) }}" class="btn" style="width: 100%; padding: 14px;">Download PDF</a>
            @endif
        </div>
    </div>
</div>
@endsection
