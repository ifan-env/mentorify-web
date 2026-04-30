<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class LandingController extends Controller
{
    public function index()
    {
        return view('landing.landing');
    }

    // Tambahkan method ini ↓
    public function tutorLanding()
    {
        return view('landing.landing-tutor');
    }
}