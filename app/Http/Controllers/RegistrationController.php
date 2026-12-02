<?php

namespace App\Http\Controllers;

use App\Mail\TicketMail;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\RateLimiter;

class RegistrationController extends Controller
{
        public function showReceipt($qrToken)
    {
        $registration = Registration::with('event')->where('qr_token', $qrToken)->firstOrFail();
        return view('events.receipt', compact('registration'));
    }

        public function publicTicket($qrToken)
    {
        $registration = Registration::with('event')->where('qr_token', $qrToken)->firstOrFail();

        // Generate QR Code
        $qrImage = base64_encode(QrCode::format('svg')->size(300)->generate($registration->qr_token));

        return view('events.public-ticket', compact('registration', 'qrImage'));
    }

        public function resendEmail($id)
    {
        $registration = Registration::with('event')->findOrFail($id);
        $event = $registration->event;

        try {
            Mail::to($registration->guest_email)->send(new TicketMail($registration, $event));
            return back()->with('success', 'Email tiket berhasil dikirim ulang ke ' . $registration->guest_email);
        } catch (\Exception $e) {
            Log::error('Gagal kirim ulang email: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim ulang email. Cek koneksi Mailpit.');
        }
    }

        // Fitur Download PDF
    public function downloadTicket(string $qrToken)
    {
        $registration = Registration::with('event')->where('qr_token', $qrToken)->firstOrFail();

        // Generate QR Code format SVG
        $qrImage = base64_encode(QrCode::format('svg')->size(300)->generate($registration->qr_token));

        $pdf = Pdf::loadView('events.ticket-pdf', compact('registration', 'qrImage'));

        return $pdf->download('Tiket_' . $registration->event->title . '_' . $registration->guest_name . '.pdf');
    }

    public function register(Request $request, int $eventId)
    {
        // Rate Limit: Maksimal 3 kali percobaan per 1 menit per IP
        $key = 'register-' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return Redirect::back()->with('error', "Terlalu banyak percobaan. Silakan tunggu $seconds detik lagi.");
        }
        RateLimiter::hit($key, 60); // 60 detik

        // ... (KODE REGISTER YANG LAMA TETAP SAMA) ...
        $event = Event::findOrFail($eventId);
        $validated = $request->validate([
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email',
        ]);

        if ($event->registrations()->count() >= $event->quota) {
            return Redirect::back()->with('error', 'Maaf, kuota event sudah penuh');
        }

        $existing = Registration::where('event_id', $eventId)->where('guest_email', $validated['guest_email'])->first();
        if ($existing) {
            return Redirect::back()->with('error', 'Email sudah terdaftar di event ini');
        }

        $qrToken = 'EVT-' . $event->id . '-' . time() . '-' . bin2hex(random_bytes(4));

        // FITUR BARU: Cek Voucher
        $voucher = $request->input('voucher_code');
        $ticketType = 'Reguler';

        if ($voucher && strtoupper($voucher) === 'VIP2024') {
            $ticketType = 'VIP';
        }

        $registration = Registration::create([
            'event_id' => $eventId,
            'guest_name' => $validated['guest_name'],
            'guest_email' => $validated['guest_email'],
            'qr_token' => $qrToken,
            'status' => 'registered',
            'voucher_code' => $voucher,
            'ticket_type' => $ticketType,
        ]);

        try {
            Mail::to($validated['guest_email'])->send(new TicketMail($registration, $event));
        } catch (\Exception $e) {
            Log::error('Gagal kirim email: ' . $e->getMessage());
        }

        return view('events.success', compact('registration', 'event'));
    }

    // ===== FITUR BARU: CEK TIKET =====
    public function checkTicketPage()
    {
        return view('events.check-ticket', ['registrations' => null]);
    }

        public function checkTicket(Request $request)
    {
        $request->validate(['search' => 'required|string']);
        $search = $request->search;

        // Cari berdasarkan email ATAU nama
        $registrations = Registration::with('event')
            ->where('guest_email', 'like', '%' . $search . '%')
            ->orWhere('guest_name', 'like', '%' . $search . '%')
            ->get();

        return view('events.check-ticket', compact('registrations'));
    }
}
