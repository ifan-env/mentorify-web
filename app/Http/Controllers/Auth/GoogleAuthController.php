<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    // Mengarahkan user ke halaman login Google
    public function redirect()
    {
        /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
        $driver = Socialite::driver('google');

        return $driver->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    // Menangani kembalian data dari Google setelah user login
    public function callback()
    {
        try {
            /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
            $driver = Socialite::driver('google');
            $googleUser = $driver->stateless()->user();

            // Cek apakah email ini sudah pernah terdaftar sebelumnya
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Jika user sudah ada (misal sebelumnya daftar manual),
                // update google_id-nya agar akunnya terhubung
                if (! $user->google_id) {
                    $user->update(['google_id' => $googleUser->getId()]);
                }
                Auth::login($user);
            } else {
                // Jika belum ada, buat user baru (Default role: Student/User -> id 4)
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => Hash::make(Str::random(24)), // Beri password acak karena dia login via Google
                    'role_id' => 4, // Default role
                    'email_verified_at' => now(), // Otomatis terverifikasi karena Google sudah valid
                ]);
                Auth::login($user);
            }

            $user = Auth::user();
            if ($user->role_id == 1) {
                return redirect('/admin');
            }
            return redirect()->route('landing');
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Gagal terhubung dengan Google.');
        }
    }
}
