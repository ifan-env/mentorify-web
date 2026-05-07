<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\TutorRegistration;
use App\Models\User;
use Illuminate\Http\Request;

class TutorController extends Controller
{
    public function index()
    {
        $tutors = TutorRegistration::with('user')
            ->where('status', 'pending')
            ->paginate(10);

        return view('admin.tutor', compact('tutors'));
    }

    public function store(Request $request)
    {
        $cvPath = null;
        if ($request->hasFile('cv')) {
            $cvPath = $request->file('cv')->store('cv', 'public');
        }

        $user = User::firstOrCreate(
            ['email' => $request->email],
            [
                'name' => $request->name,
                'password' => bcrypt('12345678'),
                'role_id' => 2
            ]
        );

        $data = TutorRegistration::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'cv' => $cvPath,
            'keahlian' => $request->keahlian
        ]);

        return back()->with('success', 'Data berhasil ditambahkan');
    }

        public function approve($id)
    {
        $registration = TutorRegistration::findOrFail($id);

        // ubah status jadi approved
        $registration->update([
            'status' => 'approved'
        ]);

        // ubah role user jadi tutor
        $registration->user->update([
            'role_id' => 3 // sesuaikan dengan role tutor di DB kamu
        ]);

        return back()->with('success', 'Tutor berhasil di-approve');
    }

    public function reject($id)
    {
        $registration = TutorRegistration::findOrFail($id);

        $registration->update([
            'status' => 'rejected'
        ]);

        return back()->with('success', 'Pengajuan tutor ditolak');
    }
}