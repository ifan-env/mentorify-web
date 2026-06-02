<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Login dan kembalikan Sanctum token.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        $user  = Auth::user();
        $token = $user->createToken('mobile')->plainTextToken;

        $formattedUser = $this->formatUser($user);

        return response()->json([
            'token' => $token,
            'role'  => $formattedUser['role'], // dibaca Flutter di root level
            'user'  => $formattedUser,
        ]);
    }

    /**
     * Logout — hapus token yang dipakai saat ini.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Berhasil logout.']);
    }

    /**
     * Data user yang sedang login.
     */

    public function me(Request $request)
    {
        return response()->json(['user' => $this->formatUser($request->user())]);
    }

    /**
     * Update FCM token untuk push notification.
     */
    public function updateFcmToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $user = $request->user();
        $user->fcm_token = $request->fcm_token;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'FCM Token berhasil diperbarui.',
        ]);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'message' => 'Password lama salah'
            ], 422);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'message' => 'Password berhasil diubah'
        ]);
    }

    // ── Helper ───────────────────────────────────────────────────────────────

    private function formatUser(User $user): array
    {
        $user->load('role', 'tutorProfile');

        $dbRole      = $user->role?->name ?? 'student';
        $tutorStatus = $user->tutorProfile?->status;

        // Jika role DB-nya 'student' tapi tutor_profile-nya 'approved',
        // anggap sebagai 'tutor' di sisi Flutter (tidak ada halaman admin di mobile).
        $appRole = ($dbRole === 'student' && $tutorStatus === 'approved')
            ? 'tutor'
            : $dbRole;

        return [
            'id'           => $user->id,
            'name'         => $user->name,
            'email'        => $user->email,
            'role'         => $appRole,
            'role_id'      => $user->role_id,                          // FIX: dibutuhkan UserModel.fromJson
            'tutor_status' => $tutorStatus,
            'avatar_url'   => $user->avatar                            // FIX: key seragam dengan UserModel
                ? asset('storage/' . $user->avatar)
                : null,
        ];
    }
}
