<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }



    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);





        try {
            // 1. MULAI TRANSAKSI DATABASE
            DB::beginTransaction();

            // 2. Buat User (Default role: Student/User biasa)
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => 3, // Asumsi 4 adalah ID untuk Student
            ]);

            // 3. Logika Generate & Kirim OTP kamu di sini
            // Contoh: 
            $otp = rand(100000, 999999);
            $user->update(['otp_code' => $otp]);
            Mail::to($user->email)->send(new OtpMail($otp));

            // 4. JIKA SEMUA SUKSES, SIMPAN PERMANEN KE DATABASE
            DB::commit();

            // 5. Simpan ID user ke session dan arahkan ke halaman OTP
            session(['verify_user_id' => $user->id]);
            return redirect()->route('otp.verify')->with('email', $user->email);
        } catch (\Exception $e) {
            DB::rollBack();

            // Catat errornya di log (storage/logs/laravel.log) agar kamu tahu penyebabnya
            Log::error('Gagal Registrasi & Kirim OTP: ' . $e->getMessage());

            // Kembalikan ke halaman register dengan pesan error
            return back()->withInput()->withErrors([
                'email' => 'Gagal mengirim kode OTP. Silakan periksa koneksi atau coba beberapa saat lagi.'
            ]);
        }
    }
}
