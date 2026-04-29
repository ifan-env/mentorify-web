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
Route::get('/', function () {
    return redirect('/admin');
});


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


/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Tutor
    Route::prefix('tutor')
        ->name('tutor.')
        ->middleware('role:tutor')
        ->group(function () {
            Route::get('/dashboard', [TutorDashboard::class, 'index'])->name('dashboard');
        });

    // Admin
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        });

    // Daftar Tutor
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