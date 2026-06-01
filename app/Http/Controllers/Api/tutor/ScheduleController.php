<?php

namespace App\Http\Controllers\Api\tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schedule;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    /**
     * Mengambil jadwal mengajar tutor yang sedang login untuk tanggal tertentu.
     * Digunakan oleh aplikasi Flutter untuk menampilkan timeline di schedule page dan dashboard.
     */
    public function getSchedules(Request $request)
    {
        $user = $request->user();
        
        $query = Schedule::where('tutor_id', $user->id);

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

            return [
                'id' => $s->id,
                'title' => $s->title,
                'desc' => $s->description,
                'date' => $s->date,
                'start_time' => Carbon::parse($s->start_time)->format('H:i'),
                'end_time' => Carbon::parse($s->end_time)->format('H:i'),
                'start' => $startDateTime,
                'end' => $endDateTime,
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

        // Format response sama seperti getSchedules() agar ClassModel.fromJson() di Flutter bisa parse
        $startDateTime = Carbon::parse($schedule->date . ' ' . $schedule->start_time)->toIso8601String();
        $endDateTime   = Carbon::parse($schedule->date . ' ' . $schedule->end_time)->toIso8601String();

        return response()->json([
            'status' => 'success',
            'message' => 'Schedule created successfully',
            'data' => [
                'id'         => $schedule->id,
                'title'      => $schedule->title,
                'desc'       => $schedule->description,
                'date'       => $schedule->date,
                'start_time' => Carbon::parse($schedule->start_time)->format('H:i'),
                'end_time'   => Carbon::parse($schedule->end_time)->format('H:i'),
                'start'      => $startDateTime,
                'end'        => $endDateTime,
                'is_booked'  => false,
                'is_active'  => $schedule->is_active ?? true,
                'repeat_days' => [],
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
}
