<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Schedule::where('tutor_id', Auth::id());

        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
        }

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        $schedules = $query->with('booking')->orderBy('date', 'asc')->orderBy('start_time', 'asc')->get();
        return view('tutor.schedule', compact('schedules'));
    }

    /**
     * Store a newly created resource in storage.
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

        Schedule::create([
            'tutor_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return redirect()->route('tutor.schedule')->with('success', 'Schedule added successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $schedule = Schedule::where('tutor_id', Auth::id())->findOrFail($id);

        if (\App\Models\Booking::where('schedule_id', $id)->exists()) {
            return redirect()->route('tutor.schedule')->with('error', 'Jadwal tidak bisa diedit karena sudah di-booking oleh student.');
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

        return redirect()->route('tutor.schedule')->with('success', 'Schedule updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $schedule = Schedule::where('tutor_id', Auth::id())->findOrFail($id);
        
        if (\App\Models\Booking::where('schedule_id', $id)->exists()) {
            return redirect()->route('tutor.schedule')->with('error', 'Jadwal tidak bisa dihapus karena sudah di-booking oleh student.');
        }

        $schedule->delete();

        return redirect()->route('tutor.schedule')->with('success', 'Schedule deleted successfully.');
    }
}
