<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\Tutor\TutorOnboardingController;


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


// ==============================================================
// 1a. OTP VERIFIKASI (guest, sebelum akun dibuat)
// ==============================================================
Route::get('/verify-otp',   [OtpVerificationController::class, 'show'])   ->name('otp.verify');
Route::post('/verify-otp',  [OtpVerificationController::class, 'check'])  ->name('otp.check');
Route::post('/otp/resend',  [OtpVerificationController::class, 'resend']) ->name('otp.resend');

// ==============================================================
// 2. ZONA GENERAL AUTH (Bisa diakses siapa saja yang sudah login)
// ==============================================================
Route::middleware('auth')->group(function () {

    // Default Dashboard (untuk Student)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

// Social Auth (Google)
Route::controller(GoogleAuthController::class)->group(function () {
    Route::get('/auth/google', 'redirect')->name('google.redirect');
    Route::get('/auth/google/callback', 'callback')->name('google.callback');
});

// OTP Verification
Route::controller(OtpVerificationController::class)->group(function () {
    Route::get('/verify-otp', 'show')->name('otp.verify');
    Route::post('/verify-otp', 'check')->name('otp.check');
});

// Localization
Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) Session::put('locale', $locale);
    return Redirect::back();
})->name('lang.switch');


/*
|--------------------------------------------------------------------------
| 2. AUTHENTICATED ROUTES (GENERAL)
|--------------------------------------------------------------------------
*/
// Route::middleware('auth')->group(function () {
//     // Rute Profile (Perbaikan untuk error "profile.edit not defined")
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });


/*
|--------------------------------------------------------------------------
| 3. TUTOR ROUTES (ROLE: TUTOR)
|--------------------------------------------------------------------------
*/
Route::prefix('tutor')->name('tutor.')->middleware(['auth'])->group(function () {
    Route::get('/onboarding',            [TutorOnboardingController::class, 'start'])       ->name('onboarding.start');
    Route::post('/onboarding/manual',    [TutorOnboardingController::class, 'manualStore']) ->name('onboarding.manual.store');
    Route::post('/onboarding/upload-cv', [TutorOnboardingController::class, 'uploadCv'])    ->name('onboarding.upload-cv');
});

// --- FITUR TUTOR: Butuh login + punya tutor profile ---
Route::prefix('tutor')->name('tutor.')->middleware(['auth'])->group(function () {

    // Area A: Pendaftaran & Status
    Route::get('/apply-tutor', [TutorRegistrationController::class, 'create'])->name('register');
    Route::post('/apply-tutor', [TutorRegistrationController::class, 'store'])->name('register.store');
    Route::view('/waiting-approval', 'tutor.waiting')->name('waiting');
    Route::view('/rejected', 'tutor.rejected')->name('rejected');

    // Area B: Fitur Inti Tutor (butuh profil tutor approved)
    Route::middleware(['is.tutor'])->group(function () {
        Route::get('/dashboard', [TutorDashboard::class, 'index'])->name('dashboard');
        Route::get('/reviews', [TutorReviewController::class, 'index'])->name('reviews');

        Route::get('/schedule', [TutorScheduleController::class, 'index'])->name('schedule');
        Route::post('/schedule', [TutorScheduleController::class, 'store'])->name('schedule.store');
        Route::put('/schedule/{id}', [TutorScheduleController::class, 'update'])->name('schedule.update');
        Route::delete('/schedule/{id}', [TutorScheduleController::class, 'destroy'])->name('schedule.destroy');

        Route::get('/profile', [TutorProfileController::class, 'showTutorProfile'])->name('profile');
        Route::get('/settings', [TutorProfileController::class, 'editTutorSettings'])->name('settings');
        Route::put('/settings', [TutorProfileController::class, 'updateTutorSettings'])->name('settings.update');

        // Profile & Settings
        
    });
});


/*
|--------------------------------------------------------------------------
| 4. ADMIN ROUTES (ROLE: ADMIN)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // CRUD Management (Resources)
    Route::resource('pengguna', UserController::class)->except(['create', 'show', 'edit']);
    Route::resource('tutor', TutorController::class)->except(['create', 'show', 'edit']);
    Route::resource('ebook', EbookController::class)->except(['create', 'show', 'edit']);

    // Tutor Approvals
    Route::post('/tutor/{id}/approve', [TutorController::class, 'approve'])->name('tutor.approve');
    Route::post('/tutor/{id}/reject', [TutorController::class, 'reject'])->name('tutor.reject');

    // Reviews & Others
    Route::get('/rating', [ReviewController::class, 'index'])->name('rating');
    Route::delete('/rating/{id}', [ReviewController::class, 'destroy'])->name('rating.delete');
    Route::get('/pemesanan', [BookingController::class, 'index'])->name('booking');
    Route::get('/dompet', [WalletController::class, 'index'])->name('wallet');
});

require __DIR__ . '/auth.php';
