<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Visitor;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        // Catat pengunjung berdasarkan IP
        Visitor::updateOrCreate(
            ['ip_address' => $request->ip()],
            ['last_activity' => now()]
        );

        // Hapus data pengunjung yang sudah tidak aktif lebih dari 5 menit
        Visitor::where('last_activity', '<', now()->subMinutes(5))->delete();

        return $next($request);
    }
}
