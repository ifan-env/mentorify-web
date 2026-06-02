<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with([
            'student',
            'schedule.tutor'
        ])->latest()->paginate(10);

        return view('admin.booking', compact('bookings'));
    }
}
