<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $booking = Booking::create([
            'schedule_id' => $request->schedule_id,
            'student_id' => $request->student_id,
            'status' => 'confirmed',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Booking berhasil',
            'data' => $booking
        ]);
    }

    public function mySchedules($studentId)
    {
        $bookings = Booking::with([
            'schedule',
            'schedule.tutor'
        ])
        ->where('student_id', $studentId)
        ->where('status', 'confirmed')
        ->get();

        return response()->json([
            'status' => 'success',
            'data' => $bookings
        ]);
    }
}