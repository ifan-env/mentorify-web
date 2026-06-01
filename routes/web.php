<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use App\Services\GoogleMeetService;

// Import Controllers
use App\Http\Controllers\Admin\{
    LandingController,
    //ProfileController,
    AdminController,
    UserController,
    TutorController,
    ReviewController,
    EbookController,
    BookingController,
    WalletController,
    TutorRegistrationController,
    DashboardController as AdminDashboard
};
use App\Http\Controllers\Auth\{OtpVerificationController, RoleSelectionController, GoogleAuthController};
use App\Http\Controllers\Tutor\{
    DashboardController as TutorDashboard,
    ReviewController as TutorReviewController,
    TutorOnboardingController,
    //ProfileController as TutorProfileController,
    ScheduleController as TutorScheduleController
};


/*
|--------------------------------------------------------------------------
| 1. PUBLIC ROUTES & AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/jadi-pengajar', [LandingController::class, 'tutorLanding'])->name('pengajar');

// Redirector cerdas setelah login
Route::get('/home', function () {
    if (Auth::check()) {
        return Auth::user()->role_id == 1
            ? redirect()->route('admin.dashboard')
            : redirect()->route('landing');
    }
    return redirect()->route('login');
})->name('home');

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

// FITUR LAIN
Route::get('/admin/ebook', [EbookController::class, 'index'])->name('admin.ebook');
Route::get('/admin/pemesanan', [BookingController::class, 'index'])->name('admin.booking');
Route::get('/admin/dompet', [WalletController::class, 'index'])->name('admin.wallet');


/*
|--------------------------------------------------------------------------
| 2. AUTHENTICATED ROUTES (GENERAL)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Rute Profile (Perbaikan untuk error "profile.edit not defined")
    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| 3. TUTOR ROUTES (ROLE: TUTOR)
|--------------------------------------------------------------------------
*/
Route::prefix('tutor')->name('tutor.')->middleware(['auth'])->group(function () {
    Route::get('/onboarding',            [TutorOnboardingController::class, 'start'])->name('onboarding.start');
    Route::get('/onboarding/manual',     [TutorOnboardingController::class, 'manual'])->name('onboarding.manual');
    Route::post('/onboarding/manual',    [TutorOnboardingController::class, 'manualStore'])->name('onboarding.manual.store');
    Route::post('/onboarding/upload-cv', [TutorOnboardingController::class, 'uploadCv'])->name('onboarding.upload-cv');
});

// --- FITUR TUTOR: Butuh login + sudah punya role tutor ---
Route::prefix('tutor')->name('tutor.')->middleware(['auth', 'role:tutor'])->group(function () {

    // Area A: Pendaftaran & Status
    Route::get('/apply-tutor', [TutorRegistrationController::class, 'create'])->name('register');
    Route::post('/apply-tutor', [TutorRegistrationController::class, 'store'])->name('register.store');
    Route::view('/waiting-approval', 'tutor.waiting')->name('waiting');
    Route::view('/rejected', 'tutor.rejected')->name('rejected');

    // Core Tutor Features
    Route::middleware(['tutor.registered'])->group(function () {
        Route::get('/dashboard', [TutorDashboard::class, 'index'])->name('dashboard');
        Route::get('/reviews', [TutorReviewController::class, 'index'])->name('reviews');

        Route::get('/schedule', [TutorScheduleController::class, 'index'])->name('schedule');
        Route::post('/schedule', [TutorScheduleController::class, 'store'])->name('schedule.store');
        Route::put('/schedule/{id}', [TutorScheduleController::class, 'update'])->name('schedule.update');
        Route::delete('/schedule/{id}', [TutorScheduleController::class, 'destroy'])->name('schedule.destroy');

        // Route::get('/profile', [TutorProfileController::class, 'showTutorProfile'])->name('profile');
        // Route::get('/settings', [TutorProfileController::class, 'editTutorSettings'])->name('settings');
        // Route::put('/settings', [TutorProfileController::class, 'updateTutorSettings'])->name('settings.update');

        //Profile & Settings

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

Route::get('/test-meet', function (
    GoogleMeetService $meetService
) {

    $link = $meetService->createMeeting(
        'Testing Mentorify',
        '2026-06-05',
        '19:00:00',
        '20:00:00'
    );

    dd($link);
});

Route::get('/test-booking-meet/{id}', function ($id) {

    $booking = \App\Models\Booking::findOrFail($id);

    $schedule = $booking->schedule;

    $meetLink = app(\App\Services\GoogleMeetService::class)
        ->createMeeting(
            $schedule->title,
            $schedule->date,
            $schedule->start_time,
            $schedule->end_time
        );

    $booking->update([
        'meeting_link' => $meetLink,
        'status' => 'confirmed'
    ]);

    return $meetLink;
});

require __DIR__ . '/auth.php';
