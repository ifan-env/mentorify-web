<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MateriController extends Controller
{
    /**
     * AJAX search — returns matching materis (from table + live tutor skills).
     */
    public function search(Request $request)
    {
        $q = trim($request->get('q', ''));

        if (strlen($q) < 1) {
            return response()->json([]);
        }

        // 1. Seeded materis
        $seeded = Materi::where('name', 'like', "%{$q}%")
            ->select('slug', 'name', 'emoji', 'category')
            ->limit(5)
            ->get();

        // 2. Skills from approved tutors not yet in materis table
        $seededNames = $seeded->pluck('name')->map(fn($n) => strtolower($n))->toArray();

        $liveSkills = TutorProfile::where('status', 'approved')
            ->whereNotNull('skills')
            ->get(['skills'])
            ->flatMap(fn($p) => collect($p->skills)->pluck('name'))
            ->unique()
            ->filter(fn($skill) => stripos($skill, $q) !== false)
            ->reject(fn($skill) => in_array(strtolower($skill), $seededNames))
            ->map(fn($skill) => [
                'slug'     => Str::slug($skill),
                'name'     => $skill,
                'emoji'    => '📚',
                'category' => 'Lainnya',
            ])
            ->values()
            ->take(5);

        $results = $seeded->map(fn($m) => [
            'slug'     => $m->slug,
            'name'     => $m->name,
            'emoji'    => $m->emoji,
            'category' => $m->category,
        ])->merge($liveSkills)->take(8)->values();

        return response()->json($results);
    }

    /**
     * Materi detail page.
     */
    public function show(string $slug)
    {
        // Try to find a seeded materi
        $materi = Materi::where('slug', $slug)->first();

        // If not seeded, build from live skill
        if (! $materi) {
            $allSkills = TutorProfile::where('status', 'approved')
                ->whereNotNull('skills')
                ->get(['skills'])
                ->flatMap(fn($p) => collect($p->skills)->pluck('name'))
                ->unique()
                ->first(fn($s) => Str::slug($s) === $slug);

            if (! $allSkills) {
                abort(404);
            }

            // Return a minimal materi object for unseed subjects
            $materi = (object) [
                'slug'        => $slug,
                'name'        => $allSkills,
                'emoji'       => '📚',
                'category'    => 'Lainnya',
                'intro'       => "Pelajari {$allSkills} bersama tutor terpilih di Mentorify.",
                'description' => "Temukan pengajar {$allSkills} terbaik di Mentorify. Para tutor kami siap membantumu memahami materi dan mencapai target belajarmu.",
                'fun_facts'   => [],
                'topics'      => [],
            ];
        }

        // Popular tutors for this materi (approved, has this skill, ordered by booking count)
        $tutors = TutorProfile::with('user')
            ->where('status', 'approved')
            ->whereNotNull('skills')
            ->get()
            ->filter(function ($profile) use ($materi) {
                $skills = collect($profile->skills)->pluck('name');
                return $skills->contains(fn($s) => strtolower($s) === strtolower($materi->name)
                    || strtolower(Str::slug($s)) === strtolower($materi->slug ?? Str::slug($materi->name)));
            })
            ->map(function ($profile) {
                $bookingCount = \App\Models\Booking::whereHas(
                    'schedule', fn($q) => $q->where('tutor_id', $profile->user_id)
                )->count();

                return [
                    'profile'       => $profile,
                    'booking_count' => $bookingCount,
                ];
            })
            ->sortByDesc('booking_count')
            ->take(6)
            ->values();

        // Popular materis for sidebar
        $popularMateris = Materi::inRandomOrder()->limit(6)->get();

        return view('landing.materi-detail', compact('materi', 'tutors', 'popularMateris'));
    }
}
