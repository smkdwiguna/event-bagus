<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika belum login, arahkan ke admin.login
        if (!auth()->check()) {
            return redirect()->route('admin.login');
        }

        // Jika sudah login tapi bukan admin, tampilkan 403
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
