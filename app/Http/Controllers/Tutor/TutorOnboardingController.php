<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;

class TutorOnboardingController extends Controller
{
    /**
     * Halaman awal onboarding — pilih metode (upload CV / manual).
     */
    public function start()
    {
        return view('landing.start');
    }

    /**
     * Halaman form profil manual.
     */
    public function manual()
    {
        return view('landing.manual');
    }

    /**
     * Simpan data profil manual ke database.
     */
    public function manualStore(Request $request)
    {
        $request->validate([
            'display_name'    => 'nullable|string|max:100',
            'title'           => 'nullable|string|max:150',
            'about'           => 'nullable|string|max:3000',
            'languages'       => 'nullable|string',
            'skills'          => 'nullable|string',
            'avatar'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'work_title'      => 'nullable|array',
            'work_company'    => 'nullable|array',
            'work_start'      => 'nullable|array',
            'work_end'        => 'nullable|array',
            'work_desc'       => 'nullable|array',
            'edu_institution' => 'nullable|array',
            'edu_field'       => 'nullable|array',
            'edu_year'        => 'nullable|array',
            'cert_name'       => 'nullable|array',
            'cert_issuer'     => 'nullable|array',
            'cert_year'       => 'nullable|array',
        ]);

        $user = Auth::user();

        // Avatar upload
        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        // Susun work_experience sebagai JSON
        $workExperience = [];
        if ($request->filled('work_title')) {
            foreach ($request->work_title as $i => $title) {
                if (empty($title)) continue;
                $workExperience[] = [
                    'title'       => $title,
                    'company'     => $request->work_company[$i]  ?? null,
                    'start_year'  => $request->work_start[$i]    ?? null,
                    'end_year'    => $request->work_end[$i]       ?? null,
                    'description' => $request->work_desc[$i]     ?? null,
                ];
            }
        }

        // Susun education sebagai JSON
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

        // Susun certifications sebagai JSON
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

        // TODO: Simpan ke TutorProfile
        // \App\Models\TutorProfile::updateOrCreate(
        //     ['user_id' => $user->id],
        //     [
        //         'display_name'    => $request->display_name,
        //         'title'           => $request->title,
        //         'about'           => $request->about,
        //         'avatar'          => $avatarPath,
        //         'languages'       => $request->languages,
        //         'skills'          => $request->skills,
        //         'work_experience' => json_encode($workExperience),
        //         'education'       => json_encode($education),
        //         'certifications'  => json_encode($certifications),
        //     ]
        // );

        // Assign role tutor ke user setelah onboarding selesai
        $tutorRole = Role::where('name', 'tutor')->first();
        if ($tutorRole) {
            $user->role_id = $tutorRole->id;
            $user->save();
        }

        return redirect()->route('tutor.dashboard')
            ->with('success', 'Profil pengajarmu berhasil dibuat!');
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

        // TODO: Simpan path ke database
        // \App\Models\TutorProfile::updateOrCreate(
        //     ['user_id' => $user->id],
        //     ['cv_file' => $cvPath]
        // );

        // Assign role tutor ke user setelah upload CV
        $tutorRole = Role::where('name', 'tutor')->first();
        if ($tutorRole) {
            $user->role_id = $tutorRole->id;
            $user->save();
        }

        return redirect()->route('tutor.onboarding.manual')
            ->with('success', 'CV berhasil diupload! Silakan lengkapi profil pengajarmu.');
    }
}