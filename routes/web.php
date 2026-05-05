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

// Semua file yang kamu pindah ke folder Admin, path-nya sudah saya sesuaikan ke \Admin\
use App\Http\Controllers\Admin\LandingController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TutorController;
use App\Http\Controllers\Admin\ReviewController; // Admin Review Controller
use App\Http\Controllers\Admin\EbookController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\WalletController;
use App\Http\Controllers\Admin\TutorRegistrationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;

// Auth & Role Controllers (Asumsi masih di folder aslinya)
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\Auth\RoleSelectionController;

// Tutor Controllers (Asumsi masih di folder aslinya)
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

// Landing Pages
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/jadi-pengajar', [LandingController::class, 'tutorLanding'])->name('pengajar');

// Polisi Lalu Lintas: Redirector cerdas setelah login
Route::get('/home', function () {
    if (Auth::check()) {
        $roleId = Auth::user()->role_id;
        if ($roleId == 1) {
            return redirect()->route('admin.dashboard');
        } elseif ($roleId == 2) {
            return redirect()->route('tutor.dashboard');
        } else {
            return redirect()->route('dashboard'); // Dashboard Student
        }
    }
    return redirect()->route('login');
})->name('home');

Route::get('/login-modern', function () {
    return view('auth.login-modern');
})->name('login.modern');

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
| 2. ZONA GENERAL AUTH (Semua user yang sudah login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Default Dashboard (Biasanya Student)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');



    // Role Selection
    Route::get('/choose-role', [RoleSelectionController::class, 'show'])->name('role.selection');
    Route::post('/choose-role', [RoleSelectionController::class, 'store'])->name('role.store');
});


/*
|--------------------------------------------------------------------------
| 3. ZONA KHUSUS TUTOR
|--------------------------------------------------------------------------
*/

// --- AREA A: ONBOARDING ---
Route::prefix('tutor')->name('tutor.')->middleware(['auth'])->group(function () {
    Route::get('/onboarding',            [TutorOnboardingController::class, 'start'])->name('onboarding.start');
    Route::get('/onboarding/manual',     [TutorOnboardingController::class, 'manual'])->name('onboarding.manual');
    Route::post('/onboarding/manual',    [TutorOnboardingController::class, 'manualStore'])->name('onboarding.manual.store');
    Route::post('/onboarding/upload-cv', [TutorOnboardingController::class, 'uploadCv'])->name('onboarding.upload-cv');
});

// --- AREA B: FITUR TUTOR (Butuh login + role tutor) ---
Route::prefix('tutor')->name('tutor.')->middleware(['auth', 'role:tutor'])->group(function () {

    // Pendaftaran & Status
    Route::get('/apply-tutor', [TutorRegistrationController::class, 'create'])->name('register');
    Route::post('/apply-tutor', [TutorRegistrationController::class, 'store'])->name('register.store');

    Route::view('/waiting-approval', 'tutor.waiting')->name('waiting');
    Route::view('/rejected', 'tutor.rejected')->name('rejected');

    // --- AREA C: FITUR INTI TUTOR ---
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

    // User Management
    Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna');
    Route::post('/pengguna', [UserController::class, 'store'])->name('pengguna.store');
    Route::put('/pengguna/{id}', [UserController::class, 'update'])->name('pengguna.update');
    Route::delete('/pengguna/{id}', [UserController::class, 'destroy'])->name('pengguna.delete');

    // Tutor Management
    Route::get('/tutor', [TutorController::class, 'index'])->name('tutor');
    Route::post('/tutor', [TutorController::class, 'store'])->name('tutor.store');
    Route::put('/tutor/{id}', [TutorController::class, 'update'])->name('tutor.update');
    Route::delete('/tutor/{id}', [TutorController::class, 'destroy'])->name('tutor.delete');
    Route::post('/tutor/{id}/approve', [TutorController::class, 'approve'])->name('tutor.approve');
    Route::post('/tutor/{id}/reject', [TutorController::class, 'reject'])->name('tutor.reject');

    // Rating Management
    Route::get('/rating', [ReviewController::class, 'index'])->name('rating');
    Route::delete('/rating/{id}', [ReviewController::class, 'destroy'])->name('rating.delete');

    // E-book Management
    Route::get('/ebook', [EbookController::class, 'index'])->name('ebook');
    Route::post('/ebook', [EbookController::class, 'store'])->name('ebook.store');
    Route::put('/ebook/{id}', [EbookController::class, 'update'])->name('ebook.update');
    Route::delete('/ebook/{id}', [EbookController::class, 'destroy'])->name('ebook.delete');

    // Fitur Lain
    Route::get('/pemesanan', [BookingController::class, 'index'])->name('booking');
    Route::get('/dompet', [WalletController::class, 'index'])->name('wallet');
});


/*
|--------------------------------------------------------------------------
| Default Laravel Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
