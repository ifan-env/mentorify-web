<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\Auth\RoleSelectionController;
use App\Http\Controllers\Tutor\DashboardController as TutorDashboard;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\EbookController;
use App\Http\Controllers\Admin\LandingController as AdminLandingController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\TutorController as AdminTutorController;
use App\Http\Controllers\Admin\TutorRegistrationController as AdminTutorRegistrationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WalletController as AdminWalletController;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Tutor\DashboardController as TutorDashboard;
use App\Http\Controllers\Tutor\ProfileController as TutorProfileController;
use App\Http\Controllers\Tutor\ReviewController as TutorReviewController;
use App\Http\Controllers\Tutor\ScheduleController as TutorScheduleController;
use App\Http\Controllers\Tutor\TutorOnboardingController;


// ==============================================================
// 1. ZONA PUBLIK (Bisa diakses siapa saja tanpa login)
// ==============================================================
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/materi/search', [\App\Http\Controllers\MateriController::class, 'search'])->name('materi.search');
Route::get('/materi/search-page', function(\Illuminate\Http\Request $r) {
    return redirect()->route('materi.search', ['q' => $r->get('q')]);
})->name('materi.search.page');
Route::get('/materi/{slug}', [\App\Http\Controllers\MateriController::class, 'show'])->name('materi.show');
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
// 1b. GOOGLE OAUTH
// ==============================================================
Route::get('/auth/google',          [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

// ==============================================================
// 2. ZONA GENERAL AUTH (Bisa diakses siapa saja yang sudah login)
// ==============================================================
Route::middleware('auth')->group(function () {

    // Default Dashboard (untuk Student)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Pemilihan Role
    Route::get('/choose-role', [RoleSelectionController::class, 'show'])->name('role.selection');
    Route::post('/choose-role', [RoleSelectionController::class, 'store'])->name('role.store');
});


    return Redirect::back();
})->name('lang.switch');
/*
|--------------------------------------------------------------------------
| Admin Pages
|--------------------------------------------------------------------------
*/
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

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
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- ONBOARDING: Hanya butuh login, belum perlu role tutor ---
Route::prefix('tutor')->name('tutor.')->middleware(['auth'])->group(function () {
    Route::get('/onboarding',            [TutorOnboardingController::class, 'start'])       ->name('onboarding.start');
    Route::post('/onboarding/manual',    [TutorOnboardingController::class, 'manualStore']) ->name('onboarding.manual.store');
    Route::post('/onboarding/upload-cv', [TutorOnboardingController::class, 'uploadCv'])    ->name('onboarding.upload-cv');
    Route::post('/onboarding/parse-cv',  [TutorOnboardingController::class, 'parseCv'])     ->name('onboarding.parse-cv');
    Route::post('/onboarding/debug-cv',  [TutorOnboardingController::class, 'debugCv'])     ->name('onboarding.debug-cv');
});

// --- FITUR TUTOR: Butuh login + punya tutor profile ---
Route::prefix('tutor')->name('tutor.')->middleware(['auth'])->group(function () {

    // Area A: Status (hanya butuh login)
    Route::view('/waiting-approval', 'tutor.waiting')->name('waiting');
    Route::view('/rejected', 'tutor.rejected')->name('rejected');

    // Area B: Fitur Inti Tutor (butuh profil tutor approved)
    Route::middleware(['is.tutor'])->group(function () {
        Route::get('/dashboard', [TutorDashboard::class, 'index'])->name('dashboard');
        Route::get('/reviews', function () {
            return view('tutor.reviews');
        })->name('reviews');
    });
});


// ==============================================================
// 4. ZONA KHUSUS ADMIN
// ==============================================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // CRUD Management
    Route::resource('pengguna', AdminUserController::class)->except(['create', 'show', 'edit']);
    Route::resource('tutor', AdminTutorController::class)->except(['create', 'show', 'edit']);
    Route::resource('ebook', EbookController::class)->except(['create', 'show', 'edit']);

    // Tutor Approvals
    Route::post('/tutor/{id}/approve', [AdminTutorController::class, 'approve'])->name('tutor.approve');
    Route::post('/tutor/{id}/reject',  [AdminTutorController::class, 'reject'])->name('tutor.reject');

    // Reviews & Others
    Route::get('/rating',          [AdminReviewController::class, 'index'])  ->name('rating');
    Route::delete('/rating/{id}',  [AdminReviewController::class, 'destroy'])->name('rating.delete');
    Route::get('/pemesanan',       [AdminBookingController::class, 'index']) ->name('booking');
    Route::get('/dompet',          [AdminWalletController::class, 'index'])  ->name('wallet');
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
