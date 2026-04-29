<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Controllers Import
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\ProfileController;

// Admin Controllers
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\ReviewController; // Admin Review Controller
use App\Http\Controllers\EbookController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;

// Auth & Role Controllers
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\Auth\RoleSelectionController;

// Tutor Controllers
use App\Http\Controllers\TutorRegistrationController;
use App\Http\Controllers\Tutor\DashboardController as TutorDashboard;
use App\Http\Controllers\Tutor\ReviewController as TutorReviewController; // Alias agar tidak bentrok dengan Admin


/*
|--------------------------------------------------------------------------
| 1. ZONA PUBLIK & REDIRECTOR PINTAR
|--------------------------------------------------------------------------
*/

// Polisi Lalu Lintas: Mengatur arah setelah login / saat buka web pertama kali
Route::get('/', function () {
    // Jika user sudah login
    if (Auth::check()) {
        $roleId = Auth::user()->role_id;

        // Arahkan ke dashboard masing-masing sesuai Role ID
        if ($roleId == 1) {
            return redirect()->route('admin.dashboard');
        } elseif ($roleId == 2) {
            return redirect()->route('tutor.dashboard');
        } else {
            return redirect()->route('dashboard'); // Dashboard Student
        }
    }

    // Jika belum login, arahkan ke halaman login
    return redirect()->route('login');
});

Route::get('/login-modern', function () {
    return view('auth.login-modern');
})->name('login.modern');

// OTP Verification (Diluar Auth karena diakses sebelum login penuh)
Route::get('/verify-otp', [OtpVerificationController::class, 'show'])->name('otp.verify');
Route::post('/verify-otp', [OtpVerificationController::class, 'check'])->name('otp.check');

// Ganti Bahasa
Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) {
        Session::put('locale', $locale);
    }
    return Redirect::back();
})->name('lang.switch');


/*
|--------------------------------------------------------------------------
| 2. ZONA GENERAL AUTH (Bisa diakses jika sudah Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Default Dashboard (Student)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    // Profile Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ----------------------------------------------------
    // ZONA KHUSUS TUTOR
    // ----------------------------------------------------
    Route::prefix('tutor')
        ->name('tutor.')
        ->middleware('role:tutor') // <-- Satpam tambahan khusus Tutor
        ->group(function () {
            Route::get('/dashboard', [TutorDashboard::class, 'index'])->name('dashboard');
            Route::get('/schedule', function () {
                return view('tutor.schedule');
            })->name('schedule');
            Route::get('/profile', [ProfileController::class, 'showTutorProfile'])->name('profile');
            Route::get('/settings', [ProfileController::class, 'editTutorSettings'])->name('settings');
            Route::put('/settings', [ProfileController::class, 'updateTutorSettings'])->name('settings.update');
        });

    // ----------------------------------------------------
    // ZONA KHUSUS ADMIN
    // ----------------------------------------------------
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin') // <-- Satpam tambahan khusus Admin
        ->group(function () {
            Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        });
    // Role Selection
    Route::get('/choose-role', [RoleSelectionController::class, 'show'])->name('role.selection');
    Route::post('/choose-role', [RoleSelectionController::class, 'store'])->name('role.store');
});


/*
|--------------------------------------------------------------------------
| 3. ZONA KHUSUS TUTOR
|--------------------------------------------------------------------------
*/
Route::prefix('tutor')->name('tutor.')->middleware(['auth', 'role:tutor'])->group(function () {

    // --- AREA A: PENDAFTARAN & STATUS ---
    Route::get('/apply-tutor', [TutorRegistrationController::class, 'create'])->name('register');
    Route::post('/apply-tutor', [TutorRegistrationController::class, 'store'])->name('register.store');

    Route::view('/waiting-approval', 'tutor.waiting')->name('waiting');
    Route::view('/rejected', 'tutor.rejected')->name('rejected');

    // --- AREA B: FITUR INTI TUTOR (Wajib sudah registrasi tutor) ---
    Route::middleware(['tutor.registered'])->group(function () {

        Route::get('/dashboard', [TutorDashboard::class, 'index'])->name('dashboard');
        Route::get('/reviews', [TutorReviewController::class, 'index'])->name('reviews');

        Route::get('/schedule', function () {
            return view('tutor.schedule');
        })->name('schedule');

        Route::get('/profile', function () {
            return view('tutor.profile');
        })->name('profile');

        Route::get('/settings', function () {
            return view('tutor.settings');
        })->name('settings');
    });
});


/*
|--------------------------------------------------------------------------
| 4. ZONA KHUSUS ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna');
    Route::get('/tutor', [TutorController::class, 'index'])->name('tutor');
    Route::get('/rating', [ReviewController::class, 'index'])->name('rating');
    Route::get('/ebook', [EbookController::class, 'index'])->name('ebook');
    Route::get('/pemesanan', [BookingController::class, 'index'])->name('booking');
    Route::get('/dompet', [WalletController::class, 'index'])->name('wallet');
});


/*
|--------------------------------------------------------------------------
| Default Laravel Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
