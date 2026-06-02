<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendClassCompletionNotification;
use App\Models\Booking;
use App\Models\Review;
use App\Services\TutorPushNotificationService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        try {
            $schedule = \App\Models\Schedule::findOrFail($request->schedule_id);

            // Inisialisasi Google Client
            $client = new \Google_Client();
            $client->setAuthConfig(storage_path('app/google-calendar/service-account.json'));
            $client->addScope(\Google_Service_Calendar::CALENDAR);
            
            $service = new \Google_Service_Calendar($client);

            // Format waktu untuk Google Calendar
            $startDateTime = \Carbon\Carbon::parse($schedule->date . ' ' . $schedule->start_time, config('app.timezone'))->toRfc3339String();
            $endDateTime = \Carbon\Carbon::parse($schedule->date . ' ' . $schedule->end_time, config('app.timezone'))->toRfc3339String();

            // Setup Event Google Calendar
            $event = new \Google_Service_Calendar_Event([
                'summary' => 'Mentoring Session: ' . $schedule->title,
                'start' => [
                    'dateTime' => $startDateTime,
                    'timeZone' => config('app.timezone'),
                ],
                'end' => [
                    'dateTime' => $endDateTime,
                    'timeZone' => config('app.timezone'),
                ],
                'conferenceData' => [
                    'createRequest' => [
                        'requestId' => 'mentorify-' . time() . '-' . uniqid(),
                        'conferenceSolutionKey' => [
                            'type' => 'hangoutsMeet'
                        ]
                    ]
                ]
            ]);

            // Insert Event dan minta link Meet
            $calendarId = 'primary';
            $createdEvent = $service->events->insert($calendarId, $event, ['conferenceDataVersion' => 1]);
            $meetLink = $createdEvent->getHangoutLink();

            // Simpan ke database
            $booking = Booking::create([
                'schedule_id' => $request->schedule_id,
                'student_id' => $request->student_id,
                'status' => 'confirmed',
                'meeting_link' => $meetLink, // Link dari Google Meet
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Booking berhasil dibuat beserta link Google Meet',
                'data' => $booking
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal membuat booking: ' . $e->getMessage()
            ], 500);
        }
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
        // Auto complete booking yang waktunya sudah lewat
        $expiredBookings = Booking::with('schedule')
            ->where('status', 'confirmed')
            ->get();

        foreach ($expiredBookings as $booking) {

            if (!$booking->schedule) {
                continue;
            }

            $endDateTime = Carbon::parse(
                $booking->schedule->date . ' ' .
                $booking->schedule->end_time
            );

            if ($endDateTime->isPast()) {

                $booking->update([
                    'status' => 'completed',
                ]);
            }
        }

        // Ambil booking terbaru per schedule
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
