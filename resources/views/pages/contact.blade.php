@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')
<div style="margin-top: 24px; margin-bottom: 60px; display: flex; justify-content: center;">
    <div style="background: #fff; border-radius: 8px; padding: 48px; border: 1px solid var(--border-color); max-width: 600px; width: 100%;">
        <h1 style="font-family: 'Oswald'; font-size: 32px; color: var(--primary); margin-bottom: 8px; text-align: center;">HUBUNGI KAMI</h1>
        <p style="text-align: center; color: var(--text-muted); margin-bottom: 32px;">Ada pertanyaan atau kendala? Tim kami siap membantu.</p>

        <div style="display: flex; flex-direction: column; gap: 16px;">
            <div style="display: flex; align-items: center; gap: 16px; padding: 16px; border: 1px solid var(--border-color); border-radius: 8px;">
                <div style="background: #FEE2E2; padding: 12px; border-radius: 8px; color: var(--primary); font-size: 24px;">📧</div>
                <div>
                    <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase;">Email</div>
                    <div style="font-weight: 600;">support@eventweb.id</div>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 16px; padding: 16px; border: 1px solid var(--border-color); border-radius: 8px;">
                <div style="background: #FEE2E2; padding: 12px; border-radius: 8px; color: var(--primary); font-size: 24px;">📞</div>
                <div>
                    <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase;">Telepon / WhatsApp</div>
                    <div style="font-weight: 600;">+62 812-3456-7890</div>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 16px; padding: 16px; border: 1px solid var(--border-color); border-radius: 8px;">
                <div style="background: #FEE2E2; padding: 12px; border-radius: 8px; color: var(--primary); font-size: 24px;">📍</div>
                <div>
                    <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase;">Alamat Kantor</div>
                    <div style="font-weight: 600;">Jl. Teknologi No. 123, Jakarta Selatan</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
