<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\EbookController;
use App\Http\Controllers\Admin\LandingController as AdminLandingController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\TutorController;
use App\Http\Controllers\Admin\TutorRegistrationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WalletController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Tutor\DashboardController as TutorDashboard;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Tutor\ProfileController as TutorProfileController;
use App\Http\Controllers\Tutor\ReviewController as TutorReviewController;
use App\Http\Controllers\Tutor\ScheduleController as TutorScheduleController;
use App\Http\Controllers\Tutor\TutorOnboardingController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\WebviewTutorController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use App\Services\GoogleMeetService;
use App\Http\Controllers\Admin\WithdrawalController;


// ==============================================================
// 1. ZONA PUBLIK (Bisa diakses siapa saja tanpa login)
// ==============================================================
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/materi/search', [MateriController::class, 'search'])->name('materi.search');
Route::get('/materi/search-page', function(\Illuminate\Http\Request $r) {
    return redirect()->route('materi.search', ['q' => $r->get('q')]);
})->name('materi.search.page');
Route::get('/materi/{slug}', [MateriController::class, 'show'])->name('materi.show');
Route::get('/jadi-pengajar', [LandingController::class, 'tutorLanding'])->name('pengajar');
Route::view('/tentang-kami', 'landing.tentang-kami')->name('tentang-kami');
Route::view('/karier', 'landing.karier')->name('karier');
Route::view('/blog', 'landing.blog')->name('blog');
Route::view('/kebijakan-privasi', 'landing.kebijakan-privasi')->name('kebijakan-privasi');
Route::view('/syarat-ketentuan', 'landing.syarat-ketentuan')->name('syarat-ketentuan');

// Search materi
Route::get('/materi/search', [MateriController::class, 'search'])->name('materi.search');
Route::get('/materi/{slug}', [MateriController::class, 'show'])->name('materi.show');

// Rute sementara untuk melihat UI Login Modern
Route::get('/login-modern', function () {
    return view('auth.login-modern');
})->name('login.modern');

Route::get('/home', function () {
    if (Auth::check()) {
        $user = Auth::user();

        // Jika dia Admin, lempar ke Dashboard Admin
        if ($user->role_id == 1) {
            return redirect()->route('admin.dashboard');
        }

        // Selain Admin (Murid atau Tutor), lempar ke halaman depan/Landing Page
        return redirect()->route('landing');
    }

    return redirect()->route('login');
})->name('home');


Route::get('/webview/gateway', function (Request $request) {
    $token = $request->query('token');

    if ($token) {
        // Cari user berdasarkan token API-nya
        $accessToken = PersonalAccessToken::findToken($token);

        if ($accessToken) {
            // 1. Login-kan user ke Sesi Web
            Auth::login($accessToken->tokenable);

            // 2. Tinggalkan jejak bahwa ini dari aplikasi mobile
            session(['is_webview' => true]);

            // 3. Arahkan masuk ke halaman form aslimu!
            return redirect('/tutor/onboarding');
        }
    }

    // Kalau token salah/kosong, tampilkan pesan error ini di layar HP
    return "Akses Ditolak: Token tidak valid atau sesi kadaluarsa.";
});

// URL Pancingan untuk menutup layar Flutter (tetap biarkan ada)
Route::get('/webview/success', function () {
    return "Sukses";
});

// URL untuk membuka form pendaftaran (Membawa token dari Flutter)
Route::get('/webview/tutor-register', [WebviewTutorController::class, 'webviewRegister']);

// URL saat tombol submit ditekan di dalam form
Route::post('/webview/tutor-register', [WebviewTutorController::class, 'storeRegistration'])->name('webview.tutor.store');

// URL pancingan sukses (Bisa halaman kosong biasa, karena Flutter akan langsung menutup layarnya sepersekian detik setelah URL ini terpanggil)
Route::get('/webview/success', function () {
    return "Pendaftaran berhasil! Silakan kembali ke aplikasi.";
});

// ==============================================================
// 1a. OTP VERIFIKASI (guest, sebelum akun dibuat)
// ==============================================================
Route::get('/verify-otp', [OtpVerificationController::class, 'show'])->name('otp.verify');
Route::post('/verify-otp', [OtpVerificationController::class, 'check'])->name('otp.check');
Route::post('/otp/resend', [OtpVerificationController::class, 'resend'])->name('otp.resend');

// ==============================================================
// 2. ZONA GENERAL AUTH (Bisa diakses siapa saja yang sudah login)
// ==============================================================
Route::middleware('auth')->group(function () {

    // Default Dashboard (untuk Student)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');
});

// Social Auth (Google)
Route::controller(GoogleAuthController::class)->group(function () {
    Route::get('/auth/google', 'redirect')->name('auth.google');
    Route::get('/auth/google/callback', 'callback')->name('auth.google.callback');
});

// OTP Verification
Route::controller(OtpVerificationController::class)->group(function () {
    Route::get('/verify-otp', 'show')->name('otp.verify');
    Route::post('/verify-otp', 'check')->name('otp.check');
});

// Localization
Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) {
        Session::put('locale', $locale);
    }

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
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
});

/*
|--------------------------------------------------------------------------
| 3. TUTOR ROUTES (ROLE: TUTOR)
|--------------------------------------------------------------------------
*/
Route::prefix('tutor')->name('tutor.')->middleware(['auth'])->group(function () {
    Route::get('/onboarding', [TutorOnboardingController::class, 'start'])->name('onboarding.start');
    Route::post('/onboarding/manual', [TutorOnboardingController::class, 'manualStore'])->name('onboarding.manual.store');
    Route::post('/onboarding/upload-cv', [TutorOnboardingController::class, 'uploadCv'])->name('onboarding.upload-cv');
    Route::post('/onboarding/parse-cv', [TutorOnboardingController::class, 'parseCv'])->name('onboarding.parse-cv');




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
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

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

Route::prefix('admin')->group(function () {

    Route::get(
        '/withdrawals/{id}',
        [WithdrawalController::class, 'show']
    )->name('admin.withdrawals.show');

    Route::post(
        '/withdrawals/{id}/approve',
        [WithdrawalController::class, 'approve']
    )->name('admin.withdrawals.approve');

    Route::post(
        '/withdrawals/{id}/reject',
        [WithdrawalController::class, 'reject']
    )->name('admin.withdrawals.reject');
});
