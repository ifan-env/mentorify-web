<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Storage; // Pastikan ini ada di paling atas

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input dari Flutter
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Cek apakah email dan password cocok di database
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Email atau password salah.'
            ], 401);
        }

        // 3. Ambil data user yang berhasil login
        $user = User::where('email', $request->email)->firstOrFail();

        // 4. Buat token baru untuk mobile app
        $token = $user->createToken('auth_token')->plainTextToken;

        // 5. Kembalikan response berupa JSON ke Flutter
        // Format ini HARUS sama persis dengan yang diharapkan oleh kode Flutter kita
        return response()->json([
            'message' => 'Login sukses',
            'token' => $token,
            'user' => $user // Ini akan mengirimkan id, name, email, dan is_tutor
        ], 200);
    }

    public function logout(Request $request)
    {
        // Hapus token yang sedang digunakan
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout sukses'
        ], 200);
    }
    public function register(Request $request)
    {
        // 1. Validasi input (hapus is_tutor)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        // 2. Buat angka acak 6 digit untuk OTP
        $otp = rand(100000, 999999);

        // 3. Simpan data user baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => 3, // <-- Otomatis jadikan Murid (Sesuaikan angkanya dengan ID Murid di tabel roles kamu)
            'otp_code' => $otp,
        ]);

        // Kirim email OTP
        \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\OtpMail($otp));

        return response()->json([
            'message' => 'Registrasi berhasil. Silakan cek email untuk OTP.',
            'debug_otp' => $otp
        ], 201);
    }

    public function verifyOtp(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string'
        ]);

        // 2. Cari user berdasarkan email dan kecocokan otp_code
        $user = User::where('email', $request->email)
            ->where('otp_code', $request->otp)
            ->first();

        // 3. Jika tidak ketemu atau OTP salah
        if (!$user) {
            return response()->json([
                'message' => 'Kode OTP salah atau sudah tidak berlaku.'
            ], 400);
        }

        // 4. Jika OTP benar, kosongkan otp_code agar tidak bisa dipakai 2x
        $user->otp_code = null;

        // (Opsional) Tandai kapan email diverifikasi jika kamu punya kolom email_verified_at
        $user->email_verified_at = now();

        $user->save();

        // 5. Langsung buatkan Token untuk Login otomatis!
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Verifikasi berhasil!',
            'token' => $token,
            'user' => $user // Data user dikirim kembali ke Flutter
        ], 200);
    }

    public function updateAvatar(Request $request)
    {
        // Validasi: pastikan yang dikirim benar-benar gambar (maksimal 2MB)
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = $request->user();

        // Kalau ada file yang dikirim
        if ($request->hasFile('avatar')) {
            // Hapus foto lama dari server (biar hardisk gak penuh)
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Simpan foto baru ke folder "storage/app/public/avatars"
            $path = $request->file('avatar')->store('avatars', 'public');

            // Simpan nama foldernya ke database
            $user->avatar = $path;
            $user->save();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Foto profil berhasil diperbarui',
            'avatar_url' => $user->avatar_url // Kembalikan URL yang baru ke Flutter
        ]);
    }
}
