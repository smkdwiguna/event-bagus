<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ScanController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\Request;

// ===== PUBLIC (GUEST) =====
Route::get('/', [EventController::class, 'index'])->name('events.index');
Route::get('/event/{id}', [EventController::class, 'show'])->name('events.show');
Route::post('/event/{id}/register', [RegistrationController::class, 'register'])->name('events.register');
Route::get('/ticket/{qr_token}/download', [RegistrationController::class, 'downloadTicket'])->name('events.download_ticket');
Route::get('/ticket/{qr_token}', [RegistrationController::class, 'publicTicket'])->name('events.public_ticket');
Route::get('/cek-tiket', [RegistrationController::class, 'checkTicketPage'])->name('events.check_ticket');
Route::post('/cek-tiket', [RegistrationController::class, 'checkTicket'])->name('events.check_ticket_post');
Route::get('/tentang', function () { return view('pages.about'); })->name('pages.about');
Route::get('/kontak', function () { return view('pages.contact'); })->name('pages.contact');
Route::get('/receipt/{qr_token}', [RegistrationController::class, 'showReceipt'])->name('events.receipt');

// ===== AUTH ADMIN =====
Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return Redirect::route('admin.dashboard');
    }

    return back()->withErrors(['email' => 'Email atau password salah']);
});

// RUTE LOGOUT YANG PASTI BERHASIL (Menerima GET & POST)
Route::match(['get', 'post'], '/admin/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return Redirect::to('/');
})->name('admin.logout');

// Rute Lupa Password
Route::get('/admin/forgot-password', [App\Http\Controllers\Auth\PasswordResetLinkController::class, 'create'])->name('password.request');
Route::post('/admin/forgot-password', [App\Http\Controllers\Auth\PasswordResetLinkController::class, 'store'])->name('password.email');
Route::get('/admin/reset-password/{token}', [App\Http\Controllers\Auth\NewPasswordController::class, 'create'])->name('password.reset');
Route::post('/admin/reset-password', [App\Http\Controllers\Auth\NewPasswordController::class, 'store'])->name('password.store');

// ===== ADMIN (PROTECTED) =====
// Pastikan middleware is_admin sudah didaftarkan di bootstrap/app.php
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Event Routes (CRUD Lengkap)
    Route::get('/event/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/event/create', [EventController::class, 'store'])->name('events.store');
    Route::get('/event/{id}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/event/{id}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/event/{id}', [EventController::class, 'destroy'])->name('events.destroy');

    // Registrations
    Route::get('/event/{id}/registrations', [AdminController::class, 'registrations'])->name('registrations');
    Route::get('/event/{id}/export', [AdminController::class, 'exportCsv'])->name('export');
    Route::get('/event/{id}/export-pdf', [AdminController::class, 'exportPdf'])->name('export.pdf');
    Route::delete('/registration/{id}', [AdminController::class, 'destroyRegistration'])->name('registrations.destroy');
    Route::post('/registration/{id}/resend', [RegistrationController::class, 'resendEmail'])->name('registrations.resend');
    Route::post('/registration/{id}/checkin', [AdminController::class, 'manualCheckin'])->name('registrations.checkin');

    // Scan QR
    Route::get('/scan', [ScanController::class, 'index'])->name('scan');
    Route::post('/scan', [ScanController::class, 'validateQr'])->name('scan.validate');

    // Fitur Settings & Utils
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'updatePassword'])->name('settings.update');
    Route::post('/settings/app', [AdminController::class, 'updateAppSettings'])->name('settings.app');
    Route::post('/reset-demo', [AdminController::class, 'resetDemo'])->name('reset.demo');
    Route::get('/clear-cache', [AdminController::class, 'clearCache'])->name('clear.cache');
    Route::get('/backup-database', [AdminController::class, 'backupDatabase'])->name('backup');
    Route::get('/activity-log', [AdminController::class, 'activityLog'])->name('activity.log');

    // Broadcast & Reminder
    Route::get('/event/{id}/broadcast', [AdminController::class, 'broadcastForm'])->name('events.broadcast');
    Route::post('/event/{id}/broadcast', [AdminController::class, 'sendBroadcast'])->name('events.broadcast.send');
    Route::post('/send-reminders', [AdminController::class, 'sendReminders'])->name('send.reminders');
    Route::post('/event/{id}/toggle-close', [AdminController::class, 'toggleClose'])->name('events.toggle_close');
});
