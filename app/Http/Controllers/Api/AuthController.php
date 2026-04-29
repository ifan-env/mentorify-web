<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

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
}
