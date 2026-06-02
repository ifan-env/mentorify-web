<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckTutorProfile
{
    public function handle(Request $request, Closure $next)
    {
        /** @var User $user */
        $user = Auth::user();

        // 1. Kalau dia Tutor resmi, silakan masuk ke Dasbor Tutor
        if ($user && $user->isApprovedTutor()) {
            return $next($request);
        }

        // 2. Kalau dia sudah daftar tapi belum di-approve, lempar ke ruang tunggu
        if ($user && $user->hasAppliedTutor()) {
            return redirect()->route('tutor.waiting');
        }

        // 3. Kalau belum daftar sama sekali, suruh daftar dulu
        return redirect()->route('tutor.register');
    }
}
