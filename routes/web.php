<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EbookController;
use App\Http\Controllers\Admin\LandingController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\TutorController as AdminTutorController;
use App\Http\Controllers\Admin\TutorRegistrationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WalletController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Tutor\DashboardController as TutorDashboardController;
use App\Http\Controllers\Tutor\ProfileController as TutorProfileController;
use App\Http\Controllers\Tutor\ReviewController as TutorReviewController;
use App\Http\Controllers\Tutor\ScheduleController as TutorScheduleController;
use App\Http\Controllers\Tutor\TutorOnboardingController;
use Illuminate\Support\Facades\Route;

// ==============================================================
// 1. ZONA PUBLIK (Bisa diakses siapa saja tanpa login)
// ==============================================================
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/jadi-pengajar', [LandingController::class, 'tutorLanding'])->name('pengajar');
Route::view('/tentang-kami', 'landing.tentang-kami')->name('tentang-kami');
Route::view('/karier', 'landing.karier')->name('karier');
Route::view('/blog', 'landing.blog')->name('blog');
Route::view('/kebijakan-privasi', 'landing.kebijakan-privasi')->name('kebijakan-privasi');
Route::view('/syarat-ketentuan', 'landing.syarat-ketentuan')->name('syarat-ketentuan');

// Rute sementara untuk melihat UI Login Modern
Route::get('/login-modern', function () {
    return view('auth.login-modern');
})->name('login.modern');

// Google OAuth (harus bisa diakses tanpa login)
Route::controller(GoogleAuthController::class)->group(function () {
    Route::get('/auth/google', 'redirect')->name('auth.google');
    Route::get('/auth/google/callback', 'callback')->name('google.callback');
});

// OTP setelah register (belum login)
Route::controller(OtpVerificationController::class)->group(function () {
    Route::get('/verify-otp', 'show')->name('otp.verify');
    Route::post('/verify-otp', 'check')->name('otp.check');
});

// Ganti bahasa (guest & user login — session + cookie, tanpa auth)
Route::get('lang/{locale}', [LocaleController::class, 'switch'])->name('lang.switch');

// ==============================================================
// 2. ZONA AUTH (User sudah login)
// ==============================================================
Route::middleware('auth')->group(function () {
    Route::get('/home', HomeController::class)->name('home');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    Route::get('/profile', [TutorProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [TutorProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [TutorProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==============================================================
// 3. TUTOR ROUTES (ROLE: TUTOR)
// ==============================================================
Route::prefix('tutor')->name('tutor.')->middleware(['auth'])->group(function () {
    Route::get('/onboarding', [TutorOnboardingController::class, 'start'])->name('onboarding.start');
    Route::post('/onboarding/manual', [TutorOnboardingController::class, 'manualStore'])->name('onboarding.manual.store');
    Route::post('/onboarding/upload-cv', [TutorOnboardingController::class, 'uploadCv'])->name('onboarding.upload-cv');
});

Route::prefix('tutor')->name('tutor.')->middleware(['auth', 'role:tutor'])->group(function () {
    Route::get('/apply-tutor', [TutorRegistrationController::class, 'create'])->name('register');
    Route::post('/apply-tutor', [TutorRegistrationController::class, 'store'])->name('register.store');
    Route::view('/waiting-approval', 'tutor.waiting')->name('waiting');
    Route::view('/rejected', 'tutor.rejected')->name('rejected');

    Route::middleware(['tutor.registered'])->group(function () {
        Route::get('/dashboard', [TutorDashboardController::class, 'index'])->name('dashboard');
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

// ==============================================================
// 4. ADMIN ROUTES (ROLE: ADMIN)
// ==============================================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('pengguna', UserController::class)->except(['create', 'show', 'edit']);
    Route::resource('tutor', AdminTutorController::class)->except(['create', 'show', 'edit']);
    Route::resource('ebook', EbookController::class)->except(['create', 'show', 'edit']);

    Route::post('/tutor/{id}/approve', [AdminTutorController::class, 'approve'])->name('tutor.approve');
    Route::post('/tutor/{id}/reject', [AdminTutorController::class, 'reject'])->name('tutor.reject');

    Route::get('/rating', [AdminReviewController::class, 'index'])->name('rating');
    Route::delete('/rating/{id}', [AdminReviewController::class, 'destroy'])->name('rating.delete');
    Route::get('/pemesanan', [BookingController::class, 'index'])->name('booking');
    Route::get('/dompet', [WalletController::class, 'index'])->name('wallet');
});

require __DIR__.'/auth.php';
