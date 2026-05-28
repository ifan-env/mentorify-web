<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Pastikan user sudah login dari sistem Breeze
        if (! Auth::check()) {
            return redirect('login');
        }

        // Ambil nama role dari database
        $userRole = strtolower($request->user()->role->name);

        // Jika rolenya TIDAK SAMA dengan yang diizinkan di Route, blokir!
        if ($userRole !== $role) {
            abort(403, 'Akses Ditolak. Halaman ini bukan untuk Anda.');
        }

        // Jika sama, silakan lewat
        return $next($request);
    }
}
