<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\BroadcastMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\ReminderMail;

class AdminController extends Controller
{
        public function manualCheckin(int $id)
    {
        $registration = Registration::findOrFail($id);

        if ($registration->status === 'attended') {
            return Redirect::back()->with('error', 'Peserta ini sudah tercatat hadir.');
        }

        $registration->update([
            'status' => 'attended',
            'attended_at' => now(),
        ]);

        return Redirect::back()->with('success', 'Kehadiran ' . $registration->guest_name . ' berhasil dicatat secara manual.');
    }

        public function backupDatabase()
    {
        $filename = "backup_eventweb_" . date('Y-m-d_H-i-s') . ".sql";
        $path = storage_path('app/' . $filename);

        // Konfigurasi koneksi database dari .env
        $host = env('DB_HOST', '127.0.0.1');
        $user = env('DB_USERNAME', 'root');
        $pass = env('DB_PASSWORD', '');
        $db   = env('DB_DATABASE', 'event_qr_db');

        // Perintah mysqldump (pastikan XAMPP MySQL berjalan)
        // Sesuaikan path 'C:\xampp\mysql\bin\mysqldump.exe' dengan lokasi XAMPP Anda
        $mysqldumpPath = 'C:\xampp\mysql\bin\mysqldump.exe';

        $command = sprintf(
            '"%s" --user=%s --password=%s --host=%s %s > "%s"',
            $mysqldumpPath,
            $user,
            $pass,
            $host,
            $db,
            $path
        );

        exec($command, $output, $returnVar);

        if ($returnVar === 0 && file_exists($path)) {
            return response()->download($path)->deleteFileAfterSend(true);
        }

        return Redirect::back()->with('error', 'Gagal membuat backup. Pastikan path mysqldump.exe sudah benar.');
    }

        public function sendReminders()
    {
        // Cari event yang tanggalnya BESOK
        $tomorrow = \Carbon\Carbon::tomorrow();
        $events = Event::whereDate('event_date', $tomorrow)->get();

        $totalSent = 0;

        foreach ($events as $event) {
            $registrations = $event->registrations;
            foreach ($registrations as $reg) {
                try {
                    Mail::to($reg->guest_email)->send(new ReminderMail($event));
                    $totalSent++;
                } catch (\Exception $e) {
                    Log::error('Gagal kirim reminder: ' . $e->getMessage());
                }
            }
        }

        return Redirect::back()->with('success', "Berhasil mengirim $totalSent email pengingat untuk acara besok.");
    }

    public function activityLog()
    {
        // Ambil semua data registrasi yang sudah 'attended' (hadir)
        $logs = Registration::with('event')
            ->where('status', 'attended')
            ->orderBy('attended_at', 'desc')
            ->paginate(20);

        return view('admin.activity-log', compact('logs'));
    }

    public function clearCache()
    {
        // Menjalankan perintah artisan secara otomatis dari controller
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');

        return Redirect::back()->with('success', 'Cache berhasil dibersihkan!');
    }

    public function toggleClose(int $id)
    {
        $event = Event::findOrFail($id);
        $event->update(['is_closed' => !$event->is_closed]);

        $status = $event->is_closed ? 'ditutup' : 'dibuka';
        return Redirect::back()->with('success', "Pendaftaran event berhasil $status.");
    }

    public function broadcastForm($eventId)
    {
        $event = Event::findOrFail($eventId);
        return view('admin.broadcast', compact('event'));
    }

    public function sendBroadcast(Request $request, int $eventId)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $event = Event::findOrFail($eventId);
        $registrations = $event->registrations;

        $count = 0;
        foreach ($registrations as $reg) {
            try {
                Mail::to($reg->guest_email)->send(new BroadcastMail($request->subject, $request->message, $event->title));
                $count++;
            } catch (\Exception $e) {
                Log::error('Gagal broadcast ke ' . $reg->guest_email);
            }
        }

        return Redirect::route('admin.registrations', $event->id)->with('success', "Berhasil mengirim email ke $count peserta.");
    }

        public function dashboard()
    {
        $events = Event::orderBy('created_at', 'desc')->get();
        $totalReg = Registration::count();
        $totalAttended = Registration::where('status', 'attended')->count();

        $popularEvents = Event::withCount('registrations')
            ->orderBy('registrations_count', 'desc')
            ->take(3)
            ->get();

        // FITUR BARU: Data Tren Pendaftaran 7 Hari Terakhir
        $chartDates = [];
        $chartCounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = \Carbon\Carbon::today()->subDays($i);
            $chartDates[] = $date->format('d M');
            $chartCounts[] = Registration::whereDate('created_at', $date)->count();
        }

        return view('admin.dashboard', compact('events', 'totalReg', 'totalAttended', 'popularEvents', 'chartDates', 'chartCounts'));
    }

    public function registrations(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);

        // TAMBAHKAN ->with('event') DISINI JUGA (JIKA DIPERLUKAN)
        $query = $event->registrations()->with('event')->orderBy('created_at', 'desc');

        if ($request->has('search') && $request->search != '') {
            $query->where('guest_name', 'like', '%' . $request->search . '%')
                ->orWhere('guest_email', 'like', '%' . $request->search . '%');
        }

        $registrations = $query->paginate(10);

        return view('admin.registrations', compact('event', 'registrations'));
    }

    public function exportCsv($eventId)
    {
        $event = Event::findOrFail($eventId);
        $registrations = $event->registrations()->orderBy('created_at', 'desc')->get();

        $filename = "data_peserta_" . str_replace(' ', '_', strtolower($event->title)) . ".csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($registrations) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Nama Tamu', 'Email', 'Kode QR', 'Status', 'Waktu Hadir']);

            $no = 1;
            foreach ($registrations as $reg) {
                fputcsv($file, [
                    $no++,
                    $reg->guest_name,
                    $reg->guest_email,
                    $reg->qr_token,
                    $reg->status == 'attended' ? 'Hadir' : 'Belum Hadir',
                    $reg->attended_at ? $reg->attended_at->format('d/m/Y H:i') : '-'
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ===== FITUR SETTINGS =====
    public function settings()
    {
        return view('admin.settings');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return Redirect::back()->with('error', 'Password saat ini salah.');
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return Redirect::back()->with('success', 'Password berhasil diperbarui!');
    }

    public function updateAppSettings(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:50',
            'app_tagline' => 'required|string|max:100',
        ]);

        DB::table('settings')->updateOrInsert(['key' => 'app_name'], ['value' => $request->app_name, 'updated_at' => now(), 'created_at' => now()]);
        DB::table('settings')->updateOrInsert(['key' => 'app_tagline'], ['value' => $request->app_tagline, 'updated_at' => now(), 'created_at' => now()]);

        return Redirect::back()->with('success', 'Identitas website berhasil diperbarui!');
    }

    // ===== FITUR HAPUS PESERTA =====
    public function destroyRegistration(int $id)
    {
        $registration = Registration::findOrFail($id);
        $registration->delete();

        return Redirect::back()->with('success', 'Data peserta berhasil dihapus.');
    }

    // ===== FITUR EXPORT PDF =====
    public function exportPdf(int $eventId)
    {
        $event = Event::findOrFail($eventId);
        $registrations = $event->registrations()->orderBy('guest_name', 'asc')->get();

        $pdf = Pdf::loadView('admin.registrations-pdf', compact('event', 'registrations'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('Daftar_Hadir_' . str_replace(' ', '_', $event->title) . '.pdf');
    }

    // ===== FITUR RESET DEMO =====
    public function resetDemo()
    {
        // 1. Matikan sementara pengecekan relasi antar tabel
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();

        // 2. Hapus semua data
        Registration::truncate();
        Event::truncate();

        // 3. Nyalakan kembali pengecekan relasi
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        return Redirect::route('admin.dashboard')->with('success', 'Database berhasil dibersihkan! Sistem siap untuk didemokan dari awal.');
    }
}
