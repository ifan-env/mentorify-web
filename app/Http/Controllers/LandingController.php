<?php

namespace App\Http\Controllers;

use App\Models\TutorProfile;
use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    public function index()
    {
        return view('landing.landing');
    }

    public function tutorLanding()
    {
        $tutorProfile = Auth::check()
            ? TutorProfile::where('user_id', Auth::id())->first()
            : null;

        return view('landing.landing-tutor', compact('tutorProfile'));
    }
}