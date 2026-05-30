<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;
// import Model TutorProfile atau apapun yang kamu butuhkan nanti untuk formnya
// use App\Models\TutorProfile; 

class WebviewTutorController extends Controller
{
    // Menerima kiriman dari Flutter, membaca token, lalu menampilkan form Web
    public function webviewRegister(Request $request)
    {
        $token = $request->query('token');

        if ($token) {
            // Cari user pemilik token ini via Sanctum
            $accessToken = PersonalAccessToken::findToken($token);

            if ($accessToken) {
                // Login-kan user secara instan ke sesi Web (bukan API)
                Auth::login($accessToken->tokenable);
            }
        }

        // Pastikan kamu punya file resources/views/tutor/register_form.blade.php
        return view('tutor.register_form');
    }


    public function storeRegistration(Request $request)
    {
        // 1. Validasi input dari form web-mu
        // Sesuaikan nama-nama field ini dengan <input name="..."> di file Blade-mu
        $request->validate([
            'bio' => 'required|string',
            'education' => 'required|string',
            'experience' => 'nullable|string',
            'skills' => 'nullable|string', // atau array, tergantung inputmu
            // tambahkan validasi file CV jika ada
        ]);

        $user = Auth::user();

        // 2. Simpan atau Update ke tabel tutor_profiles
        // Pastikan model TutorProfile sudah di-import di atas file ini
        \App\Models\TutorProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'bio' => $request->bio,
                'education' => $request->education,
                'experience' => $request->experience ?? 'Belum ada pengalaman',
                'skills' => $request->skills ? json_encode(explode(',', $request->skills)) : null,
                'status' => 'pending', // Status otomatis pending untuk menunggu admin
                // 'cv_file' => $path_file_cv_jika_ada,
            ]
        );

        // 🔥 3. REDIRECT KE URL PANCINGAN
        // Ini akan memicu sensor di Flutter untuk menutup WebView secara otomatis!
        return redirect('/webview/success');
    }
    public function handle(Request $request, Closure $next)
    {
        // 1. Cek apakah Flutter benar-benar mengirimkan token
        if ($request->has('token') && !Auth::check()) {

            $token = $request->query('token');

            // Mencari token menggunakan Sanctum
            $accessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($token);

            // 🔥 JEBAKAN DEBUG: Kalau token tidak ketemu di database, tampilkan error!
            if (!$accessToken) {
                dd("Gagal! Token tidak ditemukan di database Sanctum:", $token);
            }

            // Jika ketemu, login-kan usernya
            Auth::login($accessToken->tokenable);
        }

        // 2. Tinggalkan jejak session
        if ($request->has('is_webview')) {
            session(['is_webview' => true]);
        }

        return $next($request);
    }
}
