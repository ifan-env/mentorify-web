<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $otpCode = rand(100000, 999999);

        // Simpan data registrasi + OTP di session — belum masuk database
        session([
            'pending_registration' => [
                'name'       => $request->name,
                'email'      => $request->email,
                'password'   => Hash::make($request->password),
                'otp_code'   => $otpCode,
                'expires_at' => now()->addMinutes(10)->timestamp,
            ],
        ]);

        Mail::to($request->email)->send(new OtpMail($otpCode));

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'otp_sent',
                'email'  => $request->email,
            ]);
        }

        return redirect()->route('otp.verify');
    }
}
