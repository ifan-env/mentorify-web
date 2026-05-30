<?php

namespace App\Http\Controllers\Api\tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use App\Models\Schedule;

class DashboardController extends Controller
{
    public function getStats(Request $request)
    {
        $user = $request->user();
        $tutorId = $user->id;

        // 1. Get Wallet Balance and Today Income
        $wallet = DB::table('wallets')->where('user_id', $tutorId)->first();
        $balance = $wallet ? $wallet->balance : 0;
        
        $todayBalance = DB::table('transactions')
            ->where('tutor_id', $tutorId)
            ->where('status', 'paid')
            ->whereDate('paid_at', today())
            ->sum('amount');

        // 2. Get Average Rating
        $profile = DB::table('tutor_profiles')
            ->where('user_id', $tutorId)
            ->first();
        $avgRating = $profile ? (float) $profile->rating : 0.0;

        // 3. Count unique students who booked/completed classes
        $studentCount = DB::table('bookings')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->where('schedules.tutor_id', $tutorId)
            ->whereIn('bookings.status', ['confirmed', 'completed'])
            ->distinct('bookings.student_id')
            ->count('bookings.student_id');

        // 4. Count teaching progress
        $completedSessions = DB::table('bookings')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->where('schedules.tutor_id', $tutorId)
            ->where('bookings.status', 'completed')
            ->count();

        $totalSessions = DB::table('schedules')
            ->where('tutor_id', $tutorId)
            ->count();

        // 5. Get recent reviews (rating & comment)
        $reviews = DB::table('reviews')
            ->join('bookings', 'reviews.booking_id', '=', 'bookings.id')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->join('users as students', 'bookings.student_id', '=', 'students.id')
            ->where('schedules.tutor_id', $tutorId)
            ->orderByDesc('reviews.created_at')
            ->select([
                'reviews.id',
                'reviews.rating',
                'reviews.comment',
                'reviews.created_at',
                'students.name as student_name',
                'students.avatar as student_avatar',
            ])
            ->get()
            ->map(function ($review) {
                // Generate absolute avatar URL if set
                $avatarUrl = $review->student_avatar 
                    ? asset('storage/' . $review->student_avatar) 
                    : null;

                return [
                    'id' => $review->id,
                    'rating' => $review->rating,
                    'comment' => $review->comment,
                    'created_at' => $review->created_at,
                    'student_name' => $review->student_name,
                    'student_avatar' => $avatarUrl,
                ];
            });

        // 6. Get booked students (students who currently have booked classes)
        $bookedStudents = DB::table('bookings')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->join('users as students', 'bookings.student_id', '=', 'students.id')
            ->where('schedules.tutor_id', $tutorId)
            ->whereIn('bookings.status', ['pending', 'confirmed'])
            ->orderBy('schedules.date')
            ->orderBy('schedules.start_time')
            ->select([
                'bookings.id as booking_id',
                'bookings.status as booking_status',
                'schedules.id as schedule_id',
                'schedules.title as class_title',
                'schedules.date',
                'schedules.start_time',
                'schedules.end_time',
                'students.name as student_name',
                'students.avatar as student_avatar',
            ])
            ->get()
            ->map(function ($booking) {
                $avatarUrl = $booking->student_avatar 
                    ? asset('storage/' . $booking->student_avatar) 
                    : null;

                return [
                    'booking_id' => $booking->booking_id,
                    'booking_status' => $booking->booking_status,
                    'schedule_id' => $booking->schedule_id,
                    'class_title' => $booking->class_title,
                    'date' => $booking->date,
                    'start_time' => $booking->start_time,
                    'end_time' => $booking->end_time,
                    'student_name' => $booking->student_name,
                    'student_avatar' => $avatarUrl,
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => [
                'balance' => (int) $balance,
                'today_balance' => (int) $todayBalance,
                'rating' => $avgRating,
                'student_count' => $studentCount,
                'completed_sessions' => $completedSessions,
                'total_sessions' => $totalSessions,
                'reviews' => $reviews,
                'booked_students' => $bookedStudents,
            ]
        ]);
    }
}
