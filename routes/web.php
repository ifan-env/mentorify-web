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
// Import Controller dari folder Admin
use App\Http\Controllers\Admin\LandingController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TutorController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\EbookController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\WalletController;
use App\Http\Controllers\Admin\TutorRegistrationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;

// Auth & Role Controllers
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\Auth\RoleSelectionController;
use App\Http\Controllers\Auth\GoogleAuthController;

// Tutor Controllers
use App\Http\Controllers\Tutor\DashboardController as TutorDashboard;
use App\Http\Controllers\Tutor\ReviewController as TutorReviewController;
use App\Http\Controllers\Tutor\TutorOnboardingController;
use App\Http\Controllers\Tutor\ProfileController as TutorProfileController;
use App\Http\Controllers\Tutor\ScheduleController as TutorScheduleController;


/*
|--------------------------------------------------------------------------
| 1. ZONA PUBLIK & REDIRECTOR PINTAR
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/jadi-pengajar', [LandingController::class, 'tutorLanding'])->name('pengajar');

// Polisi Lalu Lintas: Mengatur arah setelah login
Route::get('/home', function () {
    if (Auth::check()) {
        $roleId = Auth::user()->role_id;
        if ($roleId == 1) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('landing'); // Student langsung ke Landing
        }
    }
    return redirect()->route('login');
})->name('home');

Route::get('/login-modern', function () {
    return view('auth.login-modern');
})->name('login.modern');

// Google Auth
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');

// OTP Verification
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
| 2. ZONA GENERAL AUTH (Tanpa Rute Dashboard Bawaan)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Kembalikan rute profile yang tadi hilang (menggunakan ProfileController di folder Admin)

    // Role Selection
});


/*
|--------------------------------------------------------------------------
| 3. ZONA KHUSUS TUTOR
|--------------------------------------------------------------------------
*/
Route::prefix('tutor')->name('tutor.')->middleware(['auth', 'role:tutor'])->group(function () {

    // Onboarding
    Route::get('/onboarding', [TutorOnboardingController::class, 'start'])->name('onboarding.start');
    Route::get('/onboarding/manual', [TutorOnboardingController::class, 'manual'])->name('onboarding.manual');
    Route::post('/onboarding/manual', [TutorOnboardingController::class, 'manualStore'])->name('onboarding.manual.store');
    Route::post('/onboarding/upload-cv', [TutorOnboardingController::class, 'uploadCv'])->name('onboarding.upload-cv');

    // Pendaftaran
    Route::get('/apply-tutor', [TutorRegistrationController::class, 'create'])->name('register');
    Route::post('/apply-tutor', [TutorRegistrationController::class, 'store'])->name('register.store');
    Route::view('/waiting-approval', 'tutor.waiting')->name('waiting');
    Route::view('/rejected', 'tutor.rejected')->name('rejected');

    // Fitur Inti
    Route::middleware(['tutor.registered'])->group(function () {
        Route::get('/dashboard', [TutorDashboard::class, 'index'])->name('dashboard');
        Route::get('/reviews', [TutorReviewController::class, 'index'])->name('reviews');

        Route::get('/schedule', [TutorScheduleController::class, 'index'])->name('schedule');
        Route::post('/schedule', [TutorScheduleController::class, 'store'])->name('schedule.store');
        Route::put('/schedule/{id}', [TutorScheduleController::class, 'update'])->name('schedule.update');
        Route::delete('/schedule/{id}', [TutorScheduleController::class, 'destroy'])->name('schedule.destroy');

        Route::get('/profile', [TutorProfileController::class, 'showTutorProfile'])->name('profile');
        Route::get('/settings', [TutorProfileController::class, 'editTutorSettings'])->name('settings');
        Route::put('/settings', [TutorProfileController::class, 'updateTutorSettings'])->name('settings.update');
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

    // CRUD Pengguna & Tutor
    Route::resource('pengguna', UserController::class)->except(['create', 'show', 'edit']);
    Route::resource('tutor', TutorController::class)->except(['create', 'show', 'edit']);
    Route::post('/tutor/{id}/approve', [TutorController::class, 'approve'])->name('tutor.approve');
    Route::post('/tutor/{id}/reject', [TutorController::class, 'reject'])->name('tutor.reject');

    // Lainnya
    Route::get('/rating', [ReviewController::class, 'index'])->name('rating');
    Route::delete('/rating/{id}', [ReviewController::class, 'destroy'])->name('rating.delete');
    Route::resource('ebook', EbookController::class)->except(['create', 'show', 'edit']);
    Route::get('/pemesanan', [BookingController::class, 'index'])->name('booking');
    Route::get('/dompet', [WalletController::class, 'index'])->name('wallet');
});

require __DIR__ . '/auth.php';
