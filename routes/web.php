<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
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
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\Tutor\TutorOnboardingController;
use App\Http\Controllers\Tutor\ReviewController as TutorReviewController; // Alias agar tidak bentrok dengan Admin


/*
|--------------------------------------------------------------------------
| 1. ZONA PUBLIK & REDIRECTOR PINTAR
|--------------------------------------------------------------------------
*/

// ==============================================================
// 1. ZONA PUBLIK (Bisa diakses siapa saja tanpa login)
// ==============================================================
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/jadi-pengajar', [LandingController::class, 'tutorLanding'])->name('pengajar');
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

/*
|--------------------------------------------------------------------------
| Admin Pages
|--------------------------------------------------------------------------
*/
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

// USER
Route::get('/admin/pengguna', [UserController::class, 'index'])->name('admin.pengguna');
Route::post('/admin/pengguna', [UserController::class, 'store'])->name('admin.pengguna.store');
Route::put('/admin/pengguna/{id}', [UserController::class, 'update'])->name('admin.pengguna.update');
Route::delete('/admin/pengguna/{id}', [UserController::class, 'destroy'])->name('admin.pengguna.delete');

// TUTOR
Route::get('/admin/tutor', [TutorController::class, 'index'])->name('admin.tutor');
Route::post('/admin/tutor', [TutorController::class, 'store'])->name('admin.tutor.store');
Route::put('/admin/tutor/{id}', [TutorController::class, 'update'])->name('admin.tutor.update');
Route::delete('/admin/tutor/{id}', [TutorController::class, 'destroy'])->name('admin.tutor.delete');
Route::post('/admin/tutor/{id}/approve', [TutorController::class, 'approve'])->name('admin.tutor.approve');
Route::post('/admin/tutor/{id}/reject', [TutorController::class, 'reject'])->name('admin.tutor.reject');


// RATING
Route::get('/admin/rating', [ReviewController::class, 'index'])->name('admin.rating');
Route::delete('/admin/rating/{id}', [ReviewController::class, 'destroy'])->name('admin.rating.delete');

// e-book
Route::get('/admin/ebook', [EbookController::class, 'index'])->name('admin.ebook');
Route::post('/admin/ebook', [EbookController::class, 'store'])->name('admin.ebook.store');
Route::put('/admin/ebook/{id}', [EbookController::class, 'update'])->name('admin.ebook.update');
Route::delete('/admin/ebook/{id}', [EbookController::class, 'destroy'])->name('admin.ebook.delete');

// FITUR LAIN
Route::get('/admin/ebook', [EbookController::class, 'index'])->name('admin.ebook');
Route::get('/admin/pemesanan', [BookingController::class, 'index'])->name('admin.booking');
Route::get('/admin/dompet', [WalletController::class, 'index'])->name('admin.wallet');


/*
|--------------------------------------------------------------------------
| Dashboard Bawaan Login
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ==============================================================
// 2. ZONA GENERAL AUTH (Bisa diakses siapa saja yang sudah login)
// ==============================================================
Route::middleware('auth')->group(function () {

    // Default Dashboard (untuk Student)

/*
|--------------------------------------------------------------------------
| Tutor Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/tutor/dashboard', function () {
    return view('tutor.dashboard');
})->name('tutor.dashboard');


/*
|--------------------------------------------------------------------------
| OTP Verification
|--------------------------------------------------------------------------
*/
Route::get('/verify-otp', [OtpVerificationController::class, 'show'])->name('otp.verify');
Route::post('/verify-otp', [OtpVerificationController::class, 'check'])->name('otp.check');


/*
|--------------------------------------------------------------------------
| Role Selection
|--------------------------------------------------------------------------
*/
Route::get('/choose-role', [RoleSelectionController::class, 'show'])->name('role.selection');
Route::post('/choose-role', [RoleSelectionController::class, 'store'])->name('role.store');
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

    // Tutor
    // ----------------------------------------------------
    // ZONA KHUSUS TUTOR
    // ----------------------------------------------------
    Route::prefix('tutor')
        ->name('tutor.')
        ->middleware('role:tutor') // <-- Satpam tambahan khusus Tutor
        ->group(function () {
            Route::get('/dashboard', [TutorDashboard::class, 'index'])->name('dashboard');
        });

    // Admin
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


// ==============================================================
// 3. ZONA KHUSUS TUTOR
// ==============================================================

// --- ONBOARDING: Hanya butuh login, belum perlu role tutor ---
// Alur: user klik "Buat Profil Pengajar" → login → masuk sini
Route::prefix('tutor')->name('tutor.')->middleware(['auth'])->group(function () {
    Route::get('/onboarding',            [TutorOnboardingController::class, 'start'])       ->name('onboarding.start');
    Route::get('/onboarding/manual',     [TutorOnboardingController::class, 'manual'])      ->name('onboarding.manual');
    Route::post('/onboarding/manual',    [TutorOnboardingController::class, 'manualStore']) ->name('onboarding.manual.store');
    Route::post('/onboarding/upload-cv', [TutorOnboardingController::class, 'uploadCv'])    ->name('onboarding.upload-cv');
});

// --- FITUR TUTOR: Butuh login + sudah punya role tutor ---
Route::prefix('tutor')->name('tutor.')->middleware(['auth', 'role:tutor'])->group(function () {

    // Area A: Pendaftaran & Status
    Route::get('/apply-tutor', [TutorRegistrationController::class, 'create'])->name('register');
    Route::post('/apply-tutor', [TutorRegistrationController::class, 'store'])->name('register.store');
    Route::view('/waiting-approval', 'tutor.waiting')->name('waiting');
    Route::view('/rejected', 'tutor.rejected')->name('rejected');

    // Area B: Fitur Inti Tutor (butuh tutor.registered)
/*
|--------------------------------------------------------------------------
| 3. ZONA KHUSUS TUTOR
|--------------------------------------------------------------------------
*/
Route::prefix('tutor')->name('tutor.')->middleware(['auth', 'role:tutor'])->group(function () {

    // --- AREA A: PENDAFTARAN & STATUS ---
    Route::get('/apply-tutor', [TutorRegistrationController::class, 'create'])->name('register');
    Route::post('/apply-tutor', [TutorRegistrationController::class, 'store'])->name('register.store');

    // Daftar Tutor
    Route::get('/apply-tutor', [TutorRegistrationController::class, 'create'])->name('tutor.register');
    Route::post('/apply-tutor', [TutorRegistrationController::class, 'store'])->name('tutor.register.store');
    Route::view('/waiting-approval', 'tutor.waiting')->name('waiting');
    Route::view('/rejected', 'tutor.rejected')->name('rejected');

    // --- AREA B: FITUR INTI TUTOR (Wajib sudah registrasi tutor) ---
    Route::middleware(['tutor.registered'])->group(function () {
        Route::get('/dashboard', [TutorDashboard::class, 'index'])->name('dashboard');
        Route::get('/reviews', function () {
            return view('tutor.reviews');
        })->name('reviews');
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


// ==============================================================
// 5. ZONA KHUSUS BAHASA
// ==============================================================
Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) {
        Session::put('locale', $locale);
    }
    return Redirect::back();
})->name('lang.switch');

require __DIR__ . '/auth.php';
require __DIR__.'/auth.php';
/*
|--------------------------------------------------------------------------
| Default Laravel Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
