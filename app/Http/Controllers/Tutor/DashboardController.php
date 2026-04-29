<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil data user yang sedang login
        $user = Auth::user();
        $today = now()->toDateString();

        // 1-5. Data Statistik (Sama seperti sebelumnya)
        $tutorName = $user->name;
        $wallet = DB::table('wallets')->where('user_id', $user->id)->first();
        $walletBalance = $wallet ? $wallet->balance : 0;

        $todaySessionsCount = DB::table('schedules')
            ->where('tutor_id', $user->id)->where('date', $today)->count();

        $sessionsDone = DB::table('bookings')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->where('schedules.tutor_id', $user->id)
            ->where('bookings.status', 'completed')->count();

        $profile = DB::table('tutor_profiles')->where('user_id', $user->id)->first();
        $avgRating = $profile ? $profile->rating : 0.0;

        $tutorEducation = $profile && $profile->education ? $profile->education : 'Informatics Engineering';

        // 6. Upcoming Schedules (Jadwal Hari Ini / Mendatang)
        // Kita join tabel schedules dengan bookings (untuk tahu siapa yang pesan) dan users (untuk tahu nama siswanya)
        $upcomingSchedules = DB::table('schedules')
            ->join('bookings', 'schedules.id', '=', 'bookings.schedule_id')
            ->join('users as students', 'bookings.student_id', '=', 'students.id')
            ->where('schedules.tutor_id', $user->id)
            ->where('schedules.date', '>=', $today) // Ambil yang hari ini atau ke depan
            ->whereIn('bookings.status', ['pending', 'confirmed']) // Hanya yang belum selesai
            ->orderBy('schedules.date', 'asc')
            ->orderBy('schedules.start_time', 'asc')
            ->select('schedules.*', 'students.name as student_name', 'bookings.status as booking_status', 'bookings.meeting_link')
            ->take(3) // Batasi 3 kartu saja di tampilan depan
            ->get();

        // 7. Session History (Riwayat Sesi yang Selesai/Batal)
        $sessionHistories = DB::table('schedules')
            ->join('bookings', 'schedules.id', '=', 'bookings.schedule_id')
            ->join('users as students', 'bookings.student_id', '=', 'students.id')
            ->where('schedules.tutor_id', $user->id)
            ->whereIn('bookings.status', ['completed', 'canceled'])
            ->orderBy('schedules.date', 'desc')
            ->select('schedules.*', 'students.name as student_name', 'bookings.status as booking_status')
            ->take(5) // Batasi 5 baris untuk tabel
            ->get();

        return view('tutor.dashboard', [
            'tutorName' => $tutorName,
            'walletBalance' => $walletBalance,
            'todaySessionsCount' => $todaySessionsCount,
            'sessionsDone' => $sessionsDone,
            'avgRating' => number_format($avgRating, 1),
            'upcomingSchedules' => $upcomingSchedules,
            'sessionHistories' => $sessionHistories,
            'tutorEducation' => $tutorEducation,
        ]);

        // 3. Lempar data ke view dashboard
        return view('tutor.dashboard', $data);
    }
}
