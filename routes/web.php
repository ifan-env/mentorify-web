<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Admin Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\EbookController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\WalletController;

/*
|--------------------------------------------------------------------------
| Auth / Role Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\Auth\RoleSelectionController;
use App\Http\Controllers\TutorRegistrationController;
use App\Http\Controllers\Tutor\DashboardController as TutorDashboard;
use App\Http\Controllers\Tutor\ReviewController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

/*
|--------------------------------------------------------------------------
| Dashboard Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Tutor\DashboardController as TutorDashboard;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;


/*
|--------------------------------------------------------------------------
| Homepage
|--------------------------------------------------------------------------
*/
// ==============================================================
// 1. ZONA PUBLIK (Bisa diakses siapa saja tanpa login)
// ==============================================================
Route::get('/', function () {
    return redirect('/admin');
});


/*
|--------------------------------------------------------------------------
| Admin Pages
|--------------------------------------------------------------------------
*/
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

Route::get('/admin/pengguna', [UserController::class, 'index'])->name('admin.pengguna');

Route::get('/admin/tutor', [TutorController::class, 'index'])->name('admin.tutor');

Route::get('/admin/rating', [ReviewController::class, 'index'])->name('admin.rating');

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
// Rute sementara untuk melihat UI Login Modern
Route::get('/login-modern', function () {
    return view('auth.login-modern');
})->name('login.modern');

Route::get('/tutor/schedule', function () {
    return view('tutor.schedule');
})->name('tutor.schedule');

Route::get('/tutor/settings', function () {
    return view('tutor.settings');
})->name('tutor.settings');

// ==============================================================
// 2. ZONA GENERAL AUTH (Bisa diakses User/Tutor/Admin yang sudah login)
// ==============================================================
Route::middleware('auth')->group(function () {

    // Default Dashboard (Biasanya untuk Student)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    | Profile
    */
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    /*
    | Tutor Protected Routes
    */
    Route::prefix('tutor')
        ->name('tutor.')
        ->middleware('role:tutor')
        ->group(function () {

            Route::get('/dashboard', [TutorDashboard::class, 'index'])->name('dashboard');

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


    /*
    | Admin Protected Routes
    */
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {

            Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        });


    /*
    | Tutor Registration
    */
    Route::get('/apply-tutor', [TutorRegistrationController::class, 'create'])->name('tutor.register');

    Route::post('/apply-tutor', [TutorRegistrationController::class, 'store'])->name('tutor.register.store');

});


/*
|--------------------------------------------------------------------------
| Login UI
|--------------------------------------------------------------------------
*/
Route::get('/login-modern', function () {
    return view('auth.login-modern');
})->name('login.modern');


require __DIR__.'/auth.php';
            Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        });
    // Verifikasi OTP

    // Pemilihan Role
    Route::get('/choose-role', [RoleSelectionController::class, 'show'])->name('role.selection');
    Route::post('/choose-role', [RoleSelectionController::class, 'store'])->name('role.store');
});
Route::get('/verify-otp', [OtpVerificationController::class, 'show'])->name('otp.verify');
Route::post('/verify-otp', [OtpVerificationController::class, 'check'])->name('otp.check');


// ==============================================================
// 3. ZONA KHUSUS TUTOR
// ==============================================================
Route::prefix('tutor')->name('tutor.')->middleware(['auth', 'role:tutor'])->group(function () {

    // --- AREA A: PENDAFTARAN & STATUS ---
    // (Bebas dari middleware tutor.registered agar bisa diakses untuk ngisi form)
    Route::get('/apply-tutor', [TutorRegistrationController::class, 'create'])->name('register');
    Route::post('/apply-tutor', [TutorRegistrationController::class, 'store'])->name('register.store');

    // Rute status (Nanti kamu buat file view-nya: tutor/waiting.blade.php & rejected.blade.php)
    Route::view('/waiting-approval', 'tutor.waiting')->name('waiting');
    Route::view('/rejected', 'tutor.rejected')->name('rejected');


    // --- AREA B: FITUR INTI TUTOR ---
    // (DIPASANGI MIDDLEWARE tutor.registered! Jika belum ngisi form, akan dilempar keluar)
    Route::middleware(['tutor.registered'])->group(function () {

        Route::get('/dashboard', [TutorDashboard::class, 'index'])->name('dashboard');

        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews');
    });
});


// ==============================================================
// 4. ZONA KHUSUS ADMIN
// ==============================================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
});


// ==============================================================
// 5. ZONA KHUSUS BAHASA
// ==============================================================
// Route untuk ganti bahasa
Route::get('lang/{locale}', function ($locale) {
    // Pastikan hanya bahasa 'id' atau 'en' yang diizinkan
    if (in_array($locale, ['id', 'en'])) {
        Session::put('locale', $locale); // Simpan pilihan bahasa di session
    }
    return Redirect::back(); // Kembalikan user ke halaman sebelumnya
})->name('lang.switch');

// Load Auth routes bawaan Laravel (login, register, forgot password, dll)
require __DIR__ . '/auth.php';
