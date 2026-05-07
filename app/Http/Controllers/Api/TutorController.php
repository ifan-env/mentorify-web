<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class TutorController extends Controller
{
    // Mengambil semua daftar tutor
    public function index()
    {
        // Menggunakan has('tutorProfile') untuk mendukung fleksibilitas role
        $tutors = User::has('tutorProfile')
            ->with('tutorProfile')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $tutors
        ]);
    }

    // Mengambil detail 1 tutor beserta jadwal aktifnya
    public function show($id)
    {
        $tutor = User::has('tutorProfile')
            ->with(['tutorProfile', 'schedules' => function ($query) {
                // Hanya ambil jadwal yang hari ini atau ke depannya
                $query->where('date', '>=', now()->toDateString());
            }])
            ->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $tutor
        ]);
    }
}
