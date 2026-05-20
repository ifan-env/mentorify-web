<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OtpVerificationController extends Controller
{
    public function show()
    {
        if (! session('pending_registration')) {
            return redirect()->route('register');
        }
        return view('auth.verify-otp');
    }

    public function check(Request $request)
    {
        $request->validate([
            'otp_code' => 'required|digits:6',
        ]);

        $pending = session('pending_registration');

        if (! $pending) {
            $msg = 'Sesi registrasi tidak ditemukan. Silakan daftar ulang.';
            return $request->expectsJson()
                ? response()->json(['message' => $msg], 422)
                : back()->withErrors(['otp_code' => $msg]);
        }

        if (now()->timestamp > $pending['expires_at']) {
            session()->forget('pending_registration');
            $msg = 'Kode OTP sudah kadaluarsa. Silakan daftar ulang.';
            return $request->expectsJson()
                ? response()->json(['message' => $msg], 422)
                : back()->withErrors(['otp_code' => $msg]);
        }

        if ((string) $pending['otp_code'] !== (string) $request->otp_code) {
            $msg = 'Kode OTP salah.';
            return $request->expectsJson()
                ? response()->json(['message' => $msg], 422)
                : back()->withErrors(['otp_code' => $msg]);
        }

        // OTP benar — baru buat akun di database
        $defaultRole = Role::where('name', 'user')->value('id');

        User::create([
            'name'              => $pending['name'],
            'email'             => $pending['email'],
            'password'          => $pending['password'],
            'role_id'           => $defaultRole,
            'email_verified_at' => now(),
        ]);

        session()->forget('pending_registration');

        return $request->expectsJson()
            ? response()->json(['status' => 'verified'])
            : redirect()->route('login');
    }

    public function resend(Request $request)
    {
        $pending = session('pending_registration');

        if (! $pending) {
            return response()->json(['message' => 'Sesi registrasi tidak ditemukan.'], 422);
        }

        $otpCode = rand(100000, 999999);

        session([
            'pending_registration' => array_merge($pending, [
                'otp_code'   => $otpCode,
                'expires_at' => now()->addMinutes(10)->timestamp,
            ]),
        ]);

        Mail::to($pending['email'])->send(new OtpMail($otpCode));

        return response()->json(['status' => 'resent']);
    }
}
