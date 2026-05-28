<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use App\Models\User;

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

        $reviews = Review::query()
            ->with(['booking.student'])
            ->whereHas('booking.schedule', fn ($q) => $q->where('tutor_id', $id))
            ->latest()
            ->get()
            ->map(fn ($review) => [
                'id' => $review->id,
                'rating' => $review->rating,
                'comment' => $review->comment,
                'created_at' => $review->created_at?->diffForHumans() ?? '',
                'student_name' => $review->booking?->student?->name ?? 'Siswa',
                'student_avatar' => $review->booking?->student?->avatar_url ?? '',
            ])
            ->values();

        $data = $tutor->toArray();
        $data['reviews'] = $reviews;

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }
}
