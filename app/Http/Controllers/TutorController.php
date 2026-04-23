<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TutorProfile;


class TutorController extends Controller
{
    public function index()
    {
        $tutors = TutorProfile::all();
        return view('admin.tutor', compact('tutors'));
    }   
}
