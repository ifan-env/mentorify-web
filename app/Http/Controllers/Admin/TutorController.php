<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\TutorRegistration;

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

        // approve tutor profile
        $profile->update([
            'status' => 'approved',
        ]);

        // approve tutor registration
        TutorRegistration::where(
            'user_id',
            $profile->user_id
        )->update([
            'status' => 'approved',
            'rejection_reason' => null,
        ]);

        // ubah role user menjadi tutor
        $profile->user->update([
            'role_id' => 3,
        ]);

        return back()->with(
            'success',
            'Tutor berhasil di-approve'
        );
    }

    public function reject($id)
    {
        $profile = TutorProfile::findOrFail($id);

        $profile->update([
            'status' => 'rejected',
        ]);

        TutorRegistration::where(
            'user_id',
            $profile->user_id
        )->update([
            'status' => 'rejected',
        ]);

        return back()->with(
            'success',
            'Pengajuan tutor ditolak'
        );
    }
}
