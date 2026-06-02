<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Http\Request;

class TutorController extends Controller
{
    public function index()
    {
        $tutors = TutorProfile::with('user')
            ->where('status', 'pending')
            ->paginate(10);

        return view('admin.tutor', compact('tutors'));
    }

    public function store(Request $request)
    {
        $cvPath = null;
        if ($request->hasFile('cv')) {
            // Note: TutorOnboardingController stores CVs in 'tutor-cvs'
            $cvPath = $request->file('cv')->store('tutor-cvs', 'public');
        }

        $user = User::firstOrCreate(
            ['email' => $request->email],
            [
                'name' => $request->name,
                'password' => bcrypt('12345678'),
                'role_id' => 2,
            ]
        );

        $data = TutorProfile::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'cv_file' => $cvPath,
            'title' => $request->keahlian,
        ]);

        return back()->with('success', 'Data berhasil ditambahkan');
    }

    public function approve($id)
    {
        $profile = TutorProfile::findOrFail($id);

        // ubah status jadi approved
        $profile->update([
            'status' => 'approved',
        ]);

        // ubah role user jadi tutor
        $tutorRole = Role::where('name', 'tutor')->first();
        if ($tutorRole) {
            $profile->user->update([
                'role_id' => $tutorRole->id,
            ]);
        } else {
            // fallback if role tutor not found by name
            $profile->user->update([
                'role_id' => 3,
            ]);
        }

        return back()->with('success', 'Tutor berhasil di-approve');
    }

    public function reject($id)
    {
        $profile = TutorProfile::findOrFail($id);

        $profile->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Pengajuan tutor ditolak');
    }
}
