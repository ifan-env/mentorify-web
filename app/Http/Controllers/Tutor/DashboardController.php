<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('tutor.dashboard', [
            'tutorName' => $user->name,
            'walletBalance' => $this->getWalletBalance($user->id),
            'todaySessionsCount' => $this->getTodaySessions($user->id),
            'sessionsDone' => $this->getCompletedSessions($user->id),
            'avgRating' => $this->getRating($user->id),
            'tutorEducation' => $this->getEducation($user->id),
            'upcomingSchedules' => $this->getUpcomingSchedules($user->id),
            'sessionHistories' => $this->getSessionHistory($user->id),
            'weeklyIncome' => $this->getWeeklyIncome($user->id),
            'sighIncome' => $this->getSign($this->getWeeklyIncome($user->id)),
            'weeklyStudent' => $this->getWeeklyStudent($user->id),
            'sighStudent' => $this->getSign($this->getWeeklyStudent($user->id)),
            'statusAvgRating' => $this->getRatingStatus($this->getRating($user->id)),

        ]);
    }

    private function getSign($avgCount)
    {
        return $sign = $avgCount >= 0 ? '▲ ' : '▼';
    }

    private function getWalletBalance($userId)
    {
        $wallet = DB::table('wallets')->where('user_id', $userId)->first();

        return $wallet ? $wallet->balance : 0;
    }

    private function getTodaySessions($userId)
    {
        return DB::table('schedules')
            ->where('tutor_id', $userId)
            ->whereDate('date', now())
            ->count();
    }

    private function getCompletedSessions($userId)
    {
        return DB::table('bookings')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->where('schedules.tutor_id', $userId)
            ->where('bookings.status', 'completed')
            ->count();
    }

    private function getRating($userId)
    {
        $profile = DB::table('tutor_profiles')
            ->where('user_id', $userId)

            ->first();

        return $profile ? number_format($profile->rating, 1) : 0.0;
    }

    private function getEducation($userId)
    {
        $profile = DB::table('tutor_profiles')
            ->where('user_id', $userId)
            ->first();

        if (!$profile || !$profile->education) {
            return 'Informatics Engineering';
        }

        $education = json_decode($profile->education, true);

        if (is_array($education)) {
            return collect($education)
                ->map(fn($e) => ($e['institution'] ?? '') . ($e['field'] ? ' - ' . $e['field'] : '') . ($e['graduation_year'] ? ' (' . $e['graduation_year'] . ')' : ''))
                ->implode('; ');
        }

        return $profile->education;
    }

    private function getUpcomingSchedules($userId)
    {
        return DB::table('schedules')
            ->join('bookings', 'schedules.id', '=', 'bookings.schedule_id')
            ->join('users as students', 'bookings.student_id', '=', 'students.id')
            ->where('schedules.tutor_id', $userId)
            ->whereDate('schedules.date', '>=', now())
            ->whereIn('bookings.status', ['pending', 'confirmed'])
            ->orderBy('schedules.date')
            ->orderBy('schedules.start_time')
            ->select(
                'schedules.*',
                'schedules.title',
                'students.name as student_name',
                'bookings.status as booking_status',
                'bookings.meeting_link'
            )
            ->distinct()
            ->take(3)
            ->get();
    }

    private function getSessionHistory($userId)
    {
        return DB::table('schedules')
            ->join('bookings', 'schedules.id', '=', 'bookings.schedule_id')
            ->join('users as students', 'bookings.student_id', '=', 'students.id')
            ->where('schedules.tutor_id', $userId)
            ->whereIn('bookings.status', ['completed'])
            ->orderByDesc('schedules.date')
            ->select(
                'schedules.*',
                'schedules.title',
                'students.name as student_name',
                'bookings.status as booking_status'
            )
            ->take(5)
            ->get();
    }

    private function getWeeklyIncome($tutorId)
    {

        $startDate = now()->startOfWeek(); // 7 hari ke belakang
        $endDate = now()->endOfWeek();

        return DB::table('transactions')
            ->where('tutor_id', $tutorId)
            ->where('status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('amount');
    }

    private function getWeeklyStudent($tutorId)
    {
        $startDate = now()->startOfWeek(); // 7 hari ke belakang
        $endDate = now()->endOfWeek();

        $students = DB::table('bookings')
            ->join('users', 'bookings.student_id', '=', 'users.id')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->where('schedules.tutor_id', $tutorId)
            ->whereIn('bookings.status', ['completed'])
            ->whereBetween('bookings.created_at', [$startDate, $endDate])
            ->select('users.id', 'users.name')
            ->distinct()
            ->get();

        return $students->count();
    }

    private function getRatingStatus($avgRating)
    {
        $status = '';
        if ($avgRating >= 4.8) {
            $status = 'Excellent';
        } elseif ($avgRating >= 4.0) {
            $status = 'Verry good';
        } elseif ($avgRating >= 3.0) {
            $status = 'Good';
        } elseif ($avgRating >= 2.0) {
            $status = 'Fair';
        } else {
            $status = 'Poor';
        }

        return $status;
    }
}
