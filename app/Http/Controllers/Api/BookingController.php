<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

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