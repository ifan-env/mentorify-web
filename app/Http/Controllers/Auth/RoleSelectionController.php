<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RoleSelectionController extends Controller
{
    // Menampilkan UI pemilihan role
    public function show()
    {
        return view('auth.choose-role');
    }

    // Menyimpan role yang dipilih user ke database
    public function store(Request $request)
    {
        $request->validate([
            'role_id' => 'required|numeric',
        ]);

        $user = $request->user();
        $user->role_id = $request->role_id;
        $user->save();

        // CEK ROLE YANG DIPILIH
        // Misal ID 2 adalah Tutor, ID 3 adalah Student (sesuaikan dengan DB-mu)
        if ($user->role_id == 2) {
            // Jika pilih Tutor, JANGAN ke dashboard dulu, tapi ke form pendaftaran tutor
            return redirect()->route('tutor.register');
        }

        // Jika pilih Student, langsung ke dashboard utama
        return redirect()->route('dashboard');
    }
}
