<?php

namespace App\Http\Controllers;

use App\Models\TutorProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Redirect setelah login / OAuth / OTP sesuai role dan status tutor.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        return $this->redirectForUser($user);
    }

    public function redirectForUser($user): RedirectResponse
    {
        $roleName = strtolower($user->role?->name ?? '');

        if ($roleName === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($roleName === 'tutor') {
            $profile = TutorProfile::where('user_id', $user->id)->first();

            if (! $profile) {
                return redirect()->route('tutor.onboarding.start');
            }
            if ($profile->status === 'pending') {
                return redirect()->route('tutor.waiting');
            }
            if ($profile->status === 'rejected') {
                return redirect()->route('tutor.rejected');
            }

            return redirect()->route('tutor.dashboard');
        }

        if (in_array($roleName, ['student', 'norole'], true)) {
            return redirect()->route('landing');
        }

        return redirect()->route('landing');
    }
}
