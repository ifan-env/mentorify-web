<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['student', 'schedule'])->latest()->paginate(10);

        return view('admin.booking', compact('bookings'));
    }
}
