<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendClassCompletionNotification;
use App\Models\Booking;
use App\Models\Review;
use App\Services\TutorPushNotificationService;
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
            'data' => $booking,
        ]);
    }

    public function show(Request $request, Booking $booking)
    {
        $booking->loadMissing('schedule');

        if ($response = $this->authorizeParticipant($request, $booking)) {
            return $response;
        }

        return response()->json([
            'status' => 'success',
            'data' => $booking->load('schedule.tutor', 'student', 'review'),
        ]);
    }

    public function mySchedules(Request $request, $userId)
    {
        // Subquery: ambil booking ID terbaru per schedule_id untuk user ini
        $latestBookingIds = Booking::selectRaw('MAX(id) as id')
            ->where(function ($query) use ($userId) {
                $query->where('student_id', $userId)
                    ->orWhereHas('schedule', function ($q) use ($userId) {
                        $q->where('tutor_id', $userId);
                    });
            })
            ->whereIn('status', ['confirmed', 'completed'])
            ->groupBy('schedule_id')
            ->pluck('id');

        $bookings = Booking::with([
            'schedule',
            'schedule.tutor',
            'student',
            'review',
        ])
            ->whereIn('id', $latestBookingIds)
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $bookings,
        ]);
    }

    public function complete(Request $request, Booking $booking)
    {
        if ($response = $this->authorizeStudent($request, $booking)) {
            return $response;
        }

        if ($booking->status === 'completed') {
            return response()->json([
                'message' => 'Kelas sudah ditandai selesai',
                'data' => $booking->load('schedule.tutor', 'student', 'review'),
            ]);
        }

        $booking->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        SendClassCompletionNotification::dispatchSync($booking->id, 'completed');
        TutorPushNotificationService::notifyClassCompleted($booking->fresh());

        return response()->json([
            'message' => 'Kelas ditandai selesai',
            'data' => $booking->fresh()->load('schedule.tutor', 'student', 'review'),
        ]);
    }

    public function review(Request $request, Booking $booking)
    {
        if ($response = $this->authorizeStudent($request, $booking)) {
            return $response;
        }

        if ($booking->status !== 'completed') {
            return response()->json([
                'message' => 'Tandai kelas selesai terlebih dahulu sebelum memberi ulasan.',
            ], 422);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|min:10|max:500',
        ]);

        $review = Review::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'rating' => $validated['rating'],
                'comment' => $validated['review'],
            ]
        );

        $booking = $booking->fresh()->load('schedule.tutor', 'student', 'review');
        TutorPushNotificationService::notifyNewReview($booking, $review);

        return response()->json([
            'message' => 'Ulasan berhasil dikirim',
            'data' => $booking,
        ]);
    }

    /**
     * Hanya student pemilik booking yang boleh complete / review.
     */
    private function authorizeStudent(Request $request, Booking $booking)
    {
        $user = $request->user();

        if (!$user || (int) $booking->student_id !== (int) $user->id) {
            return response()->json([
                'message' => 'Anda tidak berhak mengubah booking ini.',
            ], 403);
        }

        return null;
    }

    private function authorizeParticipant(Request $request, Booking $booking)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $isStudent = (int) $booking->student_id === (int) $user->id;
        $isTutor = $booking->schedule && (int) $booking->schedule->tutor_id === (int) $user->id;

        if (!$isStudent && !$isTutor) {
            return response()->json([
                'message' => 'Anda tidak berhak melihat booking ini.',
            ], 403);
        }

        return null;
    }
}
