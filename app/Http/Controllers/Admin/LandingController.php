<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Materi;
use App\Models\TutorProfile;
use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    public function index()
    {
        $popularMateris = Materi::inRandomOrder()->limit(5)->get();
        return view('landing.landing', compact('popularMateris'));
    }

    public function tutorLanding()
    {
        $tutorProfile = Auth::check()
            ? TutorProfile::where('user_id', Auth::id())->first()
            : null;

        return view('landing.landing-tutor', compact('tutorProfile'));
    }
}