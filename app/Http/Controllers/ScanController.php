<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function index()
    {
        return view('admin.scan');
    }

    public function validateQr(Request $request)
    {
        $request->validate(['token' => 'required|string']);

        $registration = Registration::with('event')
            ->where('qr_token', $request->token)
            ->first();

        if (!$registration) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak valid / tidak dikenali'
            ]);
        }

        if ($registration->status === 'attended') {
            return response()->json([
                'success' => false,
                'message' => "{$registration->guest_name} sudah tercatat hadir pada " .
                    $registration->attended_at->format('d/m/Y H:i'),
            ]);
        }

        $registration->update([
            'status' => 'attended',
            'attended_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Kehadiran {$registration->guest_name} berhasil dicatat",
            'guest' => $registration->guest_name,
            'event' => $registration->event->title,
        ]);
    }
}
