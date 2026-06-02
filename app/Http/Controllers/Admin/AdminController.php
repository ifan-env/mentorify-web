<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $namaAdmin = $user->name;

        $totalMahasiswa = User::where('role_id', 3)->count();

        $totalPengajar = TutorProfile::where('status', 'approved')->count();

        $totalPemesanan = Booking::query()->count();

        $totalTransaksi = Transaction::query()->count();

        $recentBookings = Booking::with(['student', 'schedule.tutor'])
            ->latest()
            ->take(5)
            ->get();

        $pendingTutors = TutorProfile::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $bestReviews = Review::with(['booking.schedule.tutor'])
            ->orderBy('rating', 'desc')
            ->take(3)
            ->get();

        $bookingChart = Booking::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact(
            'totalMahasiswa',
            'totalPengajar',
            'totalPemesanan',
            'totalTransaksi',
            'recentBookings',
            'pendingTutors',
            'bestReviews',
            'bookingChart',
            'namaAdmin'
        ));
    }
}
