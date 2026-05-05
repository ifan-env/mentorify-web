<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class TutorController extends Controller
{
    // Untuk halaman Class List Screen
    public function index()
    {
        // Ambil user yang rolenya Tutor (Asumsi ID role Tutor di database kamu adalah 3)
        $tutors = User::where('role_id', 3)
            ->with('tutorProfile') // Ambil data harga dan rating
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $tutors
        ]);
    }

    // Untuk halaman Class Detail Screen
    public function show($id)
    {
        $tutor = User::where('role_id', 3)
            ->with(['tutorProfile', 'schedules' => function ($query) {
                // Hanya kirim jadwal yang hari ini atau di masa depan
                $query->where('date', '>=', now()->toDateString());
            }])
            ->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $tutor
        ]);
    }
}
