<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        // Sesuaikan dengan nama file blade login kamu,
        // jika menggunakan login-modern, ubah menjadi view('auth.login-modern')
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Validasi email dan password (memanggil fungsi di LoginRequest)
        $request->authenticate();

        // 2. Cegah serangan session fixation
        $request->session()->regenerate();

        // 3. Arahkan ke URL tujuan awal mereka sebelum login, 
        // ATAU lempar ke "Polisi Lalu Lintas" kita di rute /home jika tidak ada tujuan awal.
        return redirect()->intended(route('home'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // Setelah logout, kembali ke Landing Page
        return redirect('/');
    }

    public function updateFcmToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $user = $request->user();
        $user->update([
            'fcm_token' => $request->fcm_token
        ]);

        return response()->json(['message' => 'FCM Token berhasil diperbarui']);
    }
}
