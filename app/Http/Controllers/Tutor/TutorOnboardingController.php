<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Services\CvParserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;
use App\Models\TutorProfile;

class TutorOnboardingController extends Controller
{
    /**
     * Halaman awal onboarding — pilih metode (upload CV / manual).
     */
    public function start()
    {
        $profile = TutorProfile::where('user_id', auth()->id())->first();
        if ($profile && $profile->status === 'approved') {
            return redirect()->route('tutor.dashboard');
        }

        return view('landing.start');
    }

    /**
     * Redirect ke halaman onboarding utama.
     */
    public function manual()
    {
        return redirect()->route('tutor.onboarding.start');
    }

    /**
     * Simpan semua data profil (termasuk portfolio) ke database.
     * Dipanggil dari form utama di start.blade.php.
     */
    public function manualStore(Request $request)
    {
        $request->validate([
            'display_name'      => 'nullable|string|max:100',
            'title'             => 'nullable|string|max:150',
            'about'             => 'nullable|string|max:3000',
            'languages'         => 'nullable|string',
            'skills'            => 'nullable|string',
            'avatar'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'work_title'        => 'nullable|array',
            'work_company'      => 'nullable|array',
            'work_start'        => 'nullable|array',
            'work_end'          => 'nullable|array',
            'work_desc'         => 'nullable|array',
            'edu_institution'   => 'nullable|array',
            'edu_field'         => 'nullable|array',
            'edu_year'          => 'nullable|array',
            'cert_name'         => 'nullable|array',
            'cert_issuer'       => 'nullable|array',
            'cert_year'         => 'nullable|array',
            'portfolio_links'   => 'nullable|array',
            'portfolio_links.*' => 'nullable|url|max:255',
        ]);

        $user = auth()->user();

        // ── Avatar ──────────────────────────────────────────────
        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        // ── Work experience ──────────────────────────────────────
        $workExperience = [];
        if ($request->filled('work_title')) {
            foreach ($request->work_title as $i => $title) {
                if (empty($title)) continue;
                $workExperience[] = [
                    'title'       => $title,
                    'company'     => $request->work_company[$i] ?? null,
                    'start_year'  => $request->work_start[$i]   ?? null,
                    'end_year'    => $request->work_end[$i]      ?? null,
                    'description' => $request->work_desc[$i]     ?? null,
                ];
            }
        }

        // ── Education ────────────────────────────────────────────
        $education = [];
        if ($request->filled('edu_institution')) {
            foreach ($request->edu_institution as $i => $inst) {
                if (empty($inst)) continue;
                $education[] = [
                    'institution'     => $inst,
                    'field'           => $request->edu_field[$i] ?? null,
                    'graduation_year' => $request->edu_year[$i]  ?? null,
                ];
            }
        }

        // ── Certifications ───────────────────────────────────────
        $certifications = [];
        if ($request->filled('cert_name')) {
            foreach ($request->cert_name as $i => $name) {
                if (empty($name)) continue;
                $certifications[] = [
                    'name'   => $name,
                    'issuer' => $request->cert_issuer[$i] ?? null,
                    'year'   => $request->cert_year[$i]   ?? null,
                ];
            }
        }

        // ── Portfolio links ──────────────────────────────────────
        $portfolioLinks = collect($request->portfolio_links ?? [])
            ->filter(fn($l) => !empty($l))
            ->values()
            ->toArray();

        // ── Simpan ke tutor_profiles ─────────────────────────────
        $data = [
            'display_name'    => $request->display_name,
            'title'           => $request->title,
            'bio'             => $request->about,
            'languages'       => json_decode($request->languages, true) ?? [],
            'skills'          => json_decode($request->skills,    true) ?? [],
            'experience'      => $workExperience,
            'education'       => $education,
            'certifications'  => $certifications,
            'portfolio_links' => $portfolioLinks,
            'status'          => 'approved',
        ];

        // Hanya update avatar jika user mengunggah file baru
        if ($avatarPath) {
            $data['avatar'] = $avatarPath;
        }

        TutorProfile::updateOrCreate(['user_id' => $user->id], $data);

        // ── Assign role tutor ────────────────────────────────────
        $tutorRole = Role::where('name', 'tutor')->first();
        if ($tutorRole && $user->role_id !== $tutorRole->id) {
            $user->role_id = $tutorRole->id;
            $user->save();
        }

        return redirect()->route('tutor.dashboard')
            ->with('success', 'Profil pengajarmu berhasil dibuat! Selamat datang di dashboard.');
    }

    /**
     * Redirect ke halaman onboarding utama.
     */
    public function portfolio()
    {
        return redirect()->route('tutor.onboarding.start');
    }

    /**
     * Simpan portfolio links dari halaman portfolio standalone.
     */
    public function portfolioStore(Request $request)
    {
        $request->validate([
            'portfolio_links'   => 'nullable|array',
            'portfolio_links.*' => 'nullable|url|max:255',
        ]);

        $links = collect($request->portfolio_links ?? [])
            ->filter(fn($l) => !empty($l))
            ->values()
            ->toArray();

        TutorProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            ['portfolio_links' => $links]
        );

        return redirect()->route('tutor.waiting')
            ->with('success', 'Profil pengajarmu berhasil dibuat!');
    }

    /**
     * Parse CV dan kembalikan data sebagai JSON (untuk auto-fill form).
     */
    public function parseCv(Request $request)
    {
        $request->validate([
            'cv_file' => 'required|file|mimes:pdf|max:5120',
        ]);

        $file    = $request->file('cv_file');
        $tmpPath = $file->getRealPath();

        $parser = new CvParserService();
        $data   = $parser->parseFile($tmpPath);

        return response()->json($data);
    }

    /**
     * Debug: kembalikan teks mentah dari PDF (hanya di local/dev).
     */
    public function debugCv(Request $request)
    {
        if (! app()->isLocal()) abort(403);

        $request->validate(['cv_file' => 'required|file|mimes:pdf|max:5120']);

        $tmpPath = $request->file('cv_file')->getRealPath();
        $parser  = new CvParserService();
        $rawText = $parser->getRawText($tmpPath);
        $parsed  = $parser->parseFile($tmpPath);

        return response()->json([
            'raw_text' => $rawText,
            'parsed'   => $parsed,
        ]);
    }

    /**
     * Upload CV (LinkedIn PDF atau CV manual).
     */
    public function uploadCv(Request $request)
    {
        $request->validate([
            'cv_file' => 'required|file|mimes:pdf|max:5120',
        ]);

        $user = Auth::user();

        $cvPath = $request->file('cv_file')->store('tutor-cvs', 'public');

        TutorProfile::updateOrCreate(
            ['user_id' => $user->id],
            ['cv_file'  => $cvPath]
        );

        // Assign role tutor ke user setelah upload CV
        $tutorRole = Role::where('name', 'tutor')->first();
        if ($tutorRole && $user->role_id !== $tutorRole->id) {
            $user->role_id = $tutorRole->id;
            $user->save();
        }

        return redirect()->route('tutor.onboarding.start')
            ->with('success', 'CV berhasil diupload! Silakan lengkapi profil pengajarmu.');
    }
}
