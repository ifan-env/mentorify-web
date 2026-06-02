<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\TutorRegistration;
use Illuminate\Http\Request;
use App\Models\TutorProfile;
use Illuminate\Support\Facades\Auth;

class TutorRegistrationController extends Controller
{
    // Menampilkan halaman pendaftaran/status
    public function create()
    {
        // Cek apakah user sudah punya data pendaftaran
        // Ubah auth()->id() menjadi Auth::id()
        $registration = TutorRegistration::where('user_id', Auth::id())->first();

        // Lempar variabel registration ke View
        return view('tutor.register', compact('registration'));
    }

    // Menyimpan data pengajuan (status otomatis pending)
    public function store(Request $request)
    {
        // 1. Validasi 4 form inputan
        $request->validate([
            'phone'      => 'required|string|max:20',
            'bio'        => 'required|string|min:10',
            'education'  => 'required|string|max:255',
            'experience' => 'required|string|min:10',
        ]);

        // Ubah $user = auth()->user(); menjadi:
        $user = $request->user();

        // 2. Simpan nomor telepon ke tabel 'users'
        $user->phone = $request->phone;
        $user->save();

        // 3. Simpan data profil ke tabel 'tutor_profiles'
        TutorProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'bio'        => $request->bio,
                'education'  => $request->education,
                'experience' => $request->experience,
                'experience' => $request->experience,
                'price_per_session' => 0,   // <-- Kita set nilai default 0
                // price_per_session & rating tidak diubah di sini
            ]
        );

        // 4. Catat status pengajuan ke tabel 'tutor_registrations'
        TutorRegistration::updateOrCreate(
            ['user_id' => $user->id],
            [
                'status'     => 'pending',
                'rejection_reason' => null
            ]
        );

        return back()->with('success', 'Form pengajuan Tutor berhasil dikirim! Silakan tunggu persetujuan dari Admin.');
    }
}
