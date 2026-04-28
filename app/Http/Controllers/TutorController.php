<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TutorProfile;

class TutorController extends Controller
{
    public function index(Request $request)
    {
        $tutors = TutorProfile::latest()->paginate(10);

        return view('admin.tutor', compact('tutors'));
    }
}