@extends('layouts.app')

@section('title', 'EventWeb - Portal Event Terkini')

@section('content')
    <div class="container">

        <!-- Running Text -->
        <div
            style="background: #fff; display: flex; align-items: center; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 32px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
            <div
                style="background: var(--primary); color: white; padding: 12px 24px; font-weight: 700; font-size: 13px; white-space: nowrap; display: flex; align-items: center; gap: 8px;">
                <div style="width: 8px; height: 8px; background: white; border-radius: 50%; animation: pulse 2s infinite;">
                </div>
                UPDATE TERKINI
            </div>
            <div
                style="padding: 12px 24px; font-size: 14px; font-weight: 500; overflow: hidden; flex: 1; white-space: nowrap;">
                <marquee scrollamount="5">Dapatkan tiket event terbaru hanya di EventWeb! Sistem pendaftaran otomatis dengan
                    QR Code langsung ke email Anda.</marquee>
            </div>
        </div>

        @if (request('category'))
            <div style="margin-bottom: 24px; text-align: center;">
                <h2 style="font-size: 32px; font-family: 'Playfair Display'; color: var(--primary);">
                    Kategori: {{ request('category') }}
                </h2>
                <p style="color: var(--text-muted);">Menampilkan semua event dengan kategori {{ request('category') }}</p>
            </div>
        @endif

        @if ($events->isEmpty())
            <div
                style="background: #fff; padding: 60px; text-align: center; border-radius: 12px; border: 1px solid var(--border-color);">
                <h3 style="color: var(--text-muted); font-family: 'Inter';">Belum ada event yang dipublikasikan.</h3>
            </div>
        @else
            @php
                $headline = $events->first();
                $restEvents = $events->slice(1);
            @endphp

            <div style="display: grid; grid-template-columns: 2.2fr 1fr; gap: 32px;">

                <!-- KIRI: Event Utama (Headline) -->
                <div data-aos="fade-up">
                    <div
                        style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px; border-bottom: 2px solid var(--text-main); padding-bottom: 12px;">
                        <div style="width: 8px; height: 24px; background: var(--primary);"></div>
                        <h2 style="font-size: 28px; margin: 0; font-weight: 800;">Event Utama</h2>
                    </div>

                    <div
                        style="background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); border: 1px solid var(--border-color);">
                        <a href="{{ route('events.show', $headline->id) }}"
                            style="display: block; position: relative; height: 400px; overflow: hidden;">
                            @if ($headline->poster)
                                <img src="{{ Storage::url($headline->poster) }}" alt="{{ $headline->title }}"
                                    style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;"
                                    onmouseover="this.style.transform='scale(1.05)'"
                                    onmouseout="this.style.transform='scale(1)'">
                            @else
                                <div
                                    style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #1E293B; color: #fff;">
                                    <span
                                        style="font-size: 40px; font-weight: 700; opacity: 0.5; font-family: 'Playfair Display';">EVENT
                                        WEB</span>
                                </div>
                            @endif

                            <!-- Kategori Label -->
                            <div
                                style="position: absolute; top: 20px; left: 20px; background: var(--primary); color: white; padding: 6px 16px; font-weight: 700; font-size: 12px; border-radius: 4px; text-transform: uppercase;">
                                Headline
                            </div>
                        </a>

                        <div style="padding: 32px;">
                            <div
                                style="display: flex; gap: 16px; font-size: 13px; color: var(--text-muted); margin-bottom: 16px; font-weight: 500;">
                                <span>📍 {{ $headline->location }}</span>
                                <span>•</span>
                                <span>📅 {{ $headline->event_date->format('d F Y') }}</span>
                            </div>

                            <h2
                                style="font-size: 32px; line-height: 1.3; margin-bottom: 16px; font-family: 'Playfair Display';">
                                <a href="{{ route('events.show', $headline->id) }}"
                                    style="text-decoration: none; color: var(--text-main);">{{ $headline->title }}</a>
                            </h2>

                            <p
                                style="color: var(--text-muted); font-size: 16px; line-height: 1.7; margin-bottom: 24px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $headline->description }}
                            </p>

                            <div
                                style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-color); padding-top: 24px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div
                                        style="width: 40px; height: 40px; background: #F1F5F9; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--primary);">
                                        A</div>
                                    <div>
                                        <div style="font-size: 12px; font-weight: 700; color: var(--text-main);">Redaksi
                                            EventWeb</div>
                                        <div style="font-size: 11px; color: var(--text-muted);">Admin Event</div>
                                    </div>
                                </div>
                                <a href="{{ route('events.show', $headline->id) }}" class="btn"
                                    style="padding: 12px 24px;">Daftar Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KANAN: List Event Terbaru -->
                <div data-aos="fade-left">
                    <div
                        style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px; border-bottom: 2px solid var(--text-main); padding-bottom: 12px;">
                        <div style="width: 8px; height: 24px; background: var(--primary);"></div>
                        <h2 style="font-size: 28px; margin: 0; font-weight: 800;">Event Terbaru</h2>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        @foreach ($restEvents as $event)
                            <div style="background: #fff; border-radius: 12px; overflow: hidden; border: 1px solid var(--border-color); box-shadow: 0 2px 4px rgba(0,0,0,0.02); display: flex; height: 140px; transition: transform 0.2s;"
                                onmouseover="this.style.transform='translateY(-3px)'"
                                onmouseout="this.style.transform='translateY(0)'">

                                <div style="width: 140px; flex-shrink: 0; position: relative;">
                                    @if ($event->poster)
                                        <img src="{{ Storage::url($event->poster) }}" alt="{{ $event->title }}"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <div
                                            style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #1E293B; color: #fff; font-weight: 700; font-size: 12px;">
                                            POSTER</div>
                                    @endif
                                </div>

                                <div style="padding: 16px; display: flex; flex-direction: column; justify-content: center;">
                                    <div
                                        style="font-size: 11px; font-weight: 700; color: var(--primary); margin-bottom: 4px; text-transform: uppercase;">
                                        {{ $event->event_date->format('d M Y') }}
                                    </div>
                                    <h3
                                        style="font-size: 16px; line-height: 1.4; margin-bottom: 8px; font-family: 'Playfair Display';">
                                        <a href="{{ route('events.show', $event->id) }}"
                                            style="text-decoration: none; color: var(--text-main); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                            {{ $event->title }}
                                        </a>
                                    </h3>
                                    <div style="font-size: 12px; color: var(--text-muted);">📍
                                        {{ Str::limit($event->location, 25) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        @endif
    </div>

    <style>
        @keyframes pulse {
            0% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }

            100% {
                opacity: 1;
            }
        }

        @media (max-width: 900px) {
            div[style*="grid-template-columns: 2.2fr 1fr"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
@endsection
