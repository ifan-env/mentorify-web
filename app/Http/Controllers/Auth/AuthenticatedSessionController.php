<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\TutorProfile;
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
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user     = $request->user();
        $roleName = strtolower($user->role->name ?? '');

        if ($roleName === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($roleName === 'tutor') {
            $profile = TutorProfile::where('user_id', $user->id)->first();

            if (!$profile) {
                return redirect()->route('tutor.onboarding.start');
            }
            if ($profile->status === 'pending') {
                return redirect()->route('tutor.waiting');
            }
            if ($profile->status === 'rejected') {
                return redirect()->route('tutor.rejected');
            }
            return redirect()->intended(route('tutor.dashboard'));
        } elseif ($roleName === 'admin') { // Sesuaikan string 'student' ini dengan isi di tabel roles kamu
            return redirect()->intended(route('admin.dashboard'));
        } elseif ($roleName === 'student') { // Sesuaikan string 'student' ini dengan isi di tabel roles kamu
            return redirect()->intended(route('landing'));
        }
        // Default redirect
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

        return redirect('/');
    }
}
