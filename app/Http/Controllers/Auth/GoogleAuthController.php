<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Throwable $e) {
            Log::error('Google callback - Socialite error: ' . $e->getMessage());
            return redirect()->route('login')->withErrors(['email' => 'Google error: ' . $e->getMessage()]);
        }

        try {
            // Cari user berdasarkan google_id terlebih dahulu
            $user = User::where('google_id', $googleUser->getId())->first();

            if (! $user) {
                $user = User::where('email', $googleUser->getEmail())->first();

                if ($user) {
                    $user->google_id = $googleUser->getId();
                    $user->save();
                } else {
                    $defaultRole = Role::where('name', 'noRole')->value('id');

                    $user = User::create([
                        'name'              => $googleUser->getName(),
                        'email'             => $googleUser->getEmail(),
                        'google_id'         => $googleUser->getId(),
                        'password'          => null,
                        'role_id'           => $defaultRole,
                        'email_verified_at' => now(),
                    ]);
                }
            }

            Log::info('Google login - user found/created', ['id' => $user->id, 'email' => $user->email]);

            Auth::login($user, true);

            Log::info('Google login - Auth::login done, user authenticated: ' . (Auth::check() ? 'YES' : 'NO'));

            return $this->redirectAfterLogin($user->fresh());

        } catch (\Throwable $e) {
            Log::error('Google callback - DB/Auth error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return redirect()->route('login')->withErrors(['email' => 'Error: ' . $e->getMessage()]);
        }
    }

    private function redirectAfterLogin(User $user)
    {
        $roleName = strtolower($user->role->name ?? '');

        if ($roleName === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($roleName === 'tutor') {
            $profile = TutorProfile::where('user_id', $user->id)->first();

            if (! $profile)                       return redirect()->route('tutor.onboarding.start');
            if ($profile->status === 'pending')   return redirect()->route('tutor.waiting');
            if ($profile->status === 'rejected')  return redirect()->route('tutor.rejected');

            return redirect()->route('tutor.dashboard');
        }

        return redirect()->route('landing');
    }
}
