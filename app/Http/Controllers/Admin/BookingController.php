<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['student', 'schedule'])
            ->when($request->search, function ($q) use ($request) {
                $q->whereHas('student', fn($s) =>
                    $s->where('name', 'like', '%' . $request->search . '%')
                );
            })
            ->when($request->status, fn($q) =>
                $q->where('status', $request->status)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.booking', compact('bookings'));
    }
}
