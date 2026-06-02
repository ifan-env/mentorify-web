<?php

namespace App\Http\Controllers\Api\tutor;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Mengambil jadwal mengajar tutor yang sedang login untuk tanggal tertentu.
     * Digunakan oleh aplikasi Flutter untuk menampilkan timeline di schedule page dan dashboard.
     */
    public function getSchedules(Request $request)
    {
        $user = $request->user();

        $query = Schedule::with('booking.student')->where('tutor_id', $user->id);

        // Filter berdasarkan tanggal spesifik jika ada
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }
        // Filter berdasarkan bulan dan tahun jika ada (Berguna untuk TableCalendar di Flutter)
        else if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
            if ($request->filled('year')) {
                $query->whereYear('date', $request->year);
            }
        }

        $schedules = $query->orderBy('date', 'asc')->orderBy('start_time', 'asc')->get();

        // Format data sesuai struktur yang lebih fleksibel di Flutter
        $formatted = $schedules->map(function ($s) {
            // Menggabungkan tanggal dan jam mulai/selesai untuk di-parse menjadi DateTime di Dart
            $startDateTime = Carbon::parse($s->date . ' ' . $s->start_time)->toIso8601String();
            $endDateTime = Carbon::parse($s->date . ' ' . $s->end_time)->toIso8601String();

            $isBooked = $s->booking !== null;
            $studentName = $isBooked && $s->booking->student ? $s->booking->student->name : null;
            $studentAvatar = $isBooked && $s->booking->student ? $s->booking->student->avatar_url : null;
            $meetingLink = $isBooked ? $s->booking->meeting_link : null;

            return [
                'id' => $s->id,
                'title' => $s->title,
                'desc' => $s->description,
                'date' => $s->date,
                'start_time' => Carbon::parse($s->start_time)->format('H:i'),
                'end_time' => Carbon::parse($s->end_time)->format('H:i'),
                'start' => $startDateTime,
                'end' => $endDateTime,
                'is_booked' => $isBooked,
                'student_name' => $studentName,
                'student_avatar' => $studentAvatar,
                'meeting_link' => $meetingLink,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $formatted
        ]);
    }

    /**
     * Menyimpan jadwal baru dari Flutter
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $schedule = Schedule::create([
            'tutor_id' => $request->user()->id,
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        if ($request->has('repeat_days') && is_array($request->repeat_days) && count($request->repeat_days) > 0) {
            $baseDate = Carbon::parse($request->date);
            $weeksToRepeat = 4; // Generate for the next 4 weeks
            
            foreach ($request->repeat_days as $dayInt) {
                $firstTargetDate = $baseDate->copy();
                
                if ($firstTargetDate->dayOfWeek != $dayInt) {
                    $firstTargetDate->next($dayInt);
                }
                
                for ($i = 0; $i < $weeksToRepeat; $i++) {
                    $targetDate = $firstTargetDate->copy()->addWeeks($i);
                    
                    // Jangan buat duplikat jika harinya sama dengan hari baseDate (sudah dibuat di atas)
                    if ($targetDate->format('Y-m-d') === $baseDate->format('Y-m-d')) {
                        continue;
                    }
                    
                    Schedule::firstOrCreate([
                        'tutor_id' => $request->user()->id,
                        'date' => $targetDate->format('Y-m-d'),
                        'start_time' => $request->start_time,
                        'end_time' => $request->end_time,
                    ], [
                        'title' => $request->title,
                        'description' => $request->description,
                    ]);
                }
            }
        }

        // Format response sama seperti getSchedules() agar ClassModel.fromJson() di Flutter bisa parse
        $startDateTime = Carbon::parse($schedule->date . ' ' . $schedule->start_time)->toIso8601String();
        $endDateTime = Carbon::parse($schedule->date . ' ' . $schedule->end_time)->toIso8601String();

        return response()->json([
            'status' => 'success',
            'message' => 'Schedule created successfully',
            'data' => [
                'id' => $schedule->id,
                'title' => $schedule->title,
                'desc' => $schedule->description,
                'date' => $schedule->date,
                'start_time' => Carbon::parse($schedule->start_time)->format('H:i'),
                'end_time' => Carbon::parse($schedule->end_time)->format('H:i'),
                'start' => $startDateTime,
                'end' => $endDateTime,
                'is_booked' => false,
                'is_active' => $schedule->is_active ?? true,
                'repeat_days' => $request->repeat_days ?? [],
            ]
        ], 201);
    }

    /**
     * Menghapus jadwal dari Flutter
     */
    public function destroy(Request $request, $id)
    {
        $schedule = Schedule::where('tutor_id', $request->user()->id)->findOrFail($id);

        if (\App\Models\Booking::where('schedule_id', $id)->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Jadwal tidak bisa dihapus karena sudah di-booking oleh student.'
            ], 400);
        }

        $schedule->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Schedule deleted successfully'
        ]);
    }

    /**
     * Memperbarui jadwal dari Flutter
     */
    public function update(Request $request, $id)
    {
        $schedule = Schedule::where('tutor_id', $request->user()->id)->findOrFail($id);

        if (\App\Models\Booking::where('schedule_id', $id)->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Jadwal tidak bisa diubah karena sudah di-booking oleh student.'
            ], 400);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $schedule->update([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        if ($request->has('repeat_days') && is_array($request->repeat_days) && count($request->repeat_days) > 0) {
            $baseDate = Carbon::parse($request->date);
            $weeksToRepeat = 4; // Generate for the next 4 weeks
            
            foreach ($request->repeat_days as $dayInt) {
                $firstTargetDate = $baseDate->copy();
                
                if ($firstTargetDate->dayOfWeek != $dayInt) {
                    $firstTargetDate->next($dayInt);
                }
                
                for ($i = 0; $i < $weeksToRepeat; $i++) {
                    $targetDate = $firstTargetDate->copy()->addWeeks($i);
                    
                    if ($targetDate->format('Y-m-d') === $baseDate->format('Y-m-d')) {
                        continue;
                    }
                    
                    Schedule::firstOrCreate([
                        'tutor_id' => $request->user()->id,
                        'date' => $targetDate->format('Y-m-d'),
                        'start_time' => $request->start_time,
                        'end_time' => $request->end_time,
                    ], [
                        'title' => $request->title,
                        'description' => $request->description,
                    ]);
                }
            }
        }

        $startDateTime = Carbon::parse($schedule->date . ' ' . $schedule->start_time)->toIso8601String();
        $endDateTime = Carbon::parse($schedule->date . ' ' . $schedule->end_time)->toIso8601String();

        return response()->json([
            'status' => 'success',
            'message' => 'Schedule updated successfully',
            'data' => [
                'id' => $schedule->id,
                'title' => $schedule->title,
                'desc' => $schedule->description,
                'date' => $schedule->date,
                'start_time' => Carbon::parse($schedule->start_time)->format('H:i'),
                'end_time' => Carbon::parse($schedule->end_time)->format('H:i'),
                'start' => $startDateTime,
                'end' => $endDateTime,
                'repeat_days' => $request->repeat_days ?? [],
            ]
        ]);
    }
}
