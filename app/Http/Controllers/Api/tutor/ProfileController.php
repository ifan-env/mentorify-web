<?php

namespace App\Http\Controllers\Api\tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // READ: Ambil data profile user yang sedang login
    public function show(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'data' => $request->user()->load('tutorProfile'),
        ]);
    }

    // UPDATE: Update Nama, Email, dan Foto Profil sekaligus
    // Catatan: Gunakan method POST karena Flutter mengirim FormData (gambar)
    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Update teks
        if ($request->has('name')) {
            $user->name = $request->name;
        }
        if ($request->has('email')) {
            $user->email = $request->email;
        }

        // Update Foto (Jika ada yang diupload)
        if ($request->hasFile('avatar')) {
            // Hapus foto lama
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Simpan foto baru
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Profile berhasil diupdate!',
            'data' => $user,
        ]);
    }
}
