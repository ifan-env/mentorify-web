<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtpVerificationController extends Controller
{
    // Menampilkan halaman input OTP
    public function show()
    {
        // Cek apakah ada ID user di session, kalau tidak ada balikkan ke register
        if (!session('verify_user_id')) {
            return redirect()->route('register');
        }
        return view('auth.verify-otp');
    }

    // Mengecek apakah OTP yang diinput benar
    public function check(Request $request)
    {
        $request->validate([
            'otp_code' => 'required|numeric',
        ]);

        // Cari user berdasarkan ID yang kita simpan di session tadi
        $user = User::find(session('verify_user_id'));

        if ($user && $user->otp_code == $request->otp_code) {
            // Jika benar: hapus kode OTP di db, verifikasi email, dan login
            $user->otp_code = null;
            $user->email_verified_at = now();
            $user->save();

            Auth::login($user);

            // Hapus session sementara
            session()->forget('verify_user_id');

            // Lempar ke halaman Home!
            return redirect()->route('home')->with('success', 'Selamat datang di Mentorify!');
        }

        // Jika salah: balikkan dengan pesan error
        return back()->withErrors(['otp_code' => 'Kode OTP salah atau sudah kadaluarsa.']);
    }
}
