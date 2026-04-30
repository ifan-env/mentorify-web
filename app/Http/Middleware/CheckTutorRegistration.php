<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckTutorRegistration
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // 1. Cek apakah user ini adalah Tutor (asumsi role_id untuk tutor adalah 2, sesuaikan dengan DB kamu)
        // Kalau dia bukan tutor, biarkan saja lewat (mungkin dia admin atau student)
        if ($user->role_id != 2) {
            return $next($request);
        }

        // 2. Cek apakah dia sudah mengisi form pendaftaran di tabel tutor_registrations
        $registration = DB::table('tutor_registrations')->where('user_id', $user->id)->first();

        // JIKA BELUM MENGISI FORM SAMA SEKALI
        if (!$registration) {
            // Kecualikan rute form register itu sendiri agar tidak terjadi "Redirect Loop" (berputar-putar)
            if (!$request->routeIs('tutor.register') && !$request->routeIs('tutor.register.submit')) {
                return redirect()->route('tutor.register')->with('warning', 'Silakan lengkapi form pendaftaran Anda terlebih dahulu.');
            }
            return $next($request);
        }

        // JIKA SUDAH MENGISI FORM, TAPI STATUSNYA MASIH 'PENDING'
        if ($registration->status === 'pending') {
            // Arahkan ke halaman "Menunggu Persetujuan Admin"
            if (!$request->routeIs('tutor.waiting')) {
                return redirect()->route('tutor.waiting');
            }
            return $next($request);
        }

        // JIKA STATUSNYA 'REJECTED' (Ditolak)
        if ($registration->status === 'rejected') {
            // Bisa diarahkan ke halaman penolakan atau disuruh isi ulang
            if (!$request->routeIs('tutor.rejected')) {
                return redirect()->route('tutor.rejected');
            }
            return $next($request);
        }

        // JIKA STATUSNYA 'APPROVED', SILAKAN MASUK KE DASHBOARD!
        return $next($request);
    }
}
