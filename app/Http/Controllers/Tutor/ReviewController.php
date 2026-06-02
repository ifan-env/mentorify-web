<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    /**
     * Fungsi utama untuk menampilkan halaman
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $selectedSubject = $request->query('subject');

        $stats = $this->getOverviewStats($user->id);
        $subjects = $this->getSubjectFilters($user->id); // sekarang return ['top' => [...], 'others' => [...]]
        $reviews = $this->getReviews($user->id, $selectedSubject);

        return view('tutor.reviews', [
            'stats' => $stats,
            'subjects' => $subjects,
            'reviews' => $reviews,
            'selectedSubject' => $selectedSubject,
        ]);
    }

    /**
     * Fungsi 1: Menghitung Rata-rata & Persentase Bintang
     */
    private function getOverviewStats($tutorId)
    {
        // Ambil semua rating milik tutor ini (Join: reviews -> bookings -> schedules)
        $reviewsData = DB::table('reviews')
            ->join('bookings', 'reviews.booking_id', '=', 'bookings.id')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->where('schedules.tutor_id', $tutorId)
            ->pluck('reviews.rating');

        $totalReviews = $reviewsData->count();
        $averageRating = $totalReviews > 0 ? $reviewsData->avg() : 0;

        // Hitung distribusi jumlah tiap bintang (1-5)
        $distribution = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($reviewsData as $rating) {
            if (isset($distribution[$rating])) {
                $distribution[$rating]++;
            }
        }

        // Hitung persentase bar untuk UI
        $percentages = [];
        foreach ($distribution as $star => $count) {
            $percentages[$star] = $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0;
        }

        return [
            'total' => $totalReviews,
            'average' => number_format($averageRating, 1),
            'percentages' => $percentages,
        ];
    }

    /**
     * Fungsi 2: Mengambil Daftar Kelas untuk Filter Kiri
     */
    private function getSubjectFilters($tutorId)
    {
        $all = DB::table('reviews')
            ->join('bookings', 'reviews.booking_id', '=', 'bookings.id')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->where('schedules.tutor_id', $tutorId)
            ->select('schedules.title', DB::raw('count(reviews.id) as review_count'))
            ->groupBy('schedules.title')
            ->orderBy('review_count', 'desc')
            ->get();

        return [
            'top'    => $all->take(3),
            'others' => $all->skip(3),
        ];
    }

    /**
     * Fungsi 3: Mengambil Data Komentar Lengkap
     */
    private function getReviews($tutorId, $subjectFilter = null)
    {
        $query = DB::table('reviews')
            ->join('bookings', 'reviews.booking_id', '=', 'bookings.id')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->join('users as students', 'bookings.student_id', '=', 'students.id')
            ->where('schedules.tutor_id', $tutorId)
            ->select(
                'reviews.*',
                'students.name as student_name',
                'schedules.title as subject'
            )
            ->orderBy('reviews.created_at', 'desc');

        // Jika tutor mengklik filter kelas di kiri, tambahkan filter WHERE
        if ($subjectFilter) {
            $query->where('schedules.title', $subjectFilter);
        }

        return $query->get();
    }
}
