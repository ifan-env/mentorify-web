<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Booking;

class TutorController extends Controller
{
    public function index()
    {
        $tutors = User::has('tutorProfile')
            ->whereHas('tutorProfile', fn ($q) => $q->where('status', 'approved'))
            ->with('tutorProfile')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $tutors,
        ]);
    }

    public function show($id)
    {
        $tutor = User::has('tutorProfile')
            ->whereHas('tutorProfile', fn ($q) => $q->where('status', 'approved'))
            ->with(['tutorProfile', 'schedules' => function ($query) {
                $query->where('date', '>=', now()->toDateString())
                    ->orderBy('date')
                    ->orderBy('start_time');
            }])
            ->findOrFail($id);

        $tutor->schedules->transform(function ($schedule) {
            $isBooked = Booking::where('schedule_id', $schedule->id)
                ->whereIn('status', ['confirmed', 'pending'])
                ->exists();

            $schedule->is_booked = $isBooked;

            return $schedule;
        });

        return response()->json([
            'status' => 'success',
            'data' => $tutor,
        ]);
    }
}
