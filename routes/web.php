<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Tutor\DashboardController as TutorDashboard;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\Auth\RoleSelectionController;
use App\Http\Controllers\TutorRegistrationController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/tutor/dashboard', function () {
    return view('tutor.dashboard');
})->name('tutor.dashboard');

Route::get('/tutor/schedule', function () {
    return view('tutor.schedule');
})->name('tutor.schedule');

Route::get('/tutor/settings', function () {
    return view('tutor.settings');
})->name('tutor.settings');

Route::get('/verify-otp', function () {
    return "Silakan buka Mailtrap, cek 6 digit angkanya, dan bayangkan ada form input di halaman ini!";
})->name('otp.verify');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ----------------------------------------------------
    // ZONA KHUSUS TUTOR
    // ----------------------------------------------------
    Route::prefix('tutor')
        ->name('tutor.')
        ->middleware('role:tutor') // <-- Satpam tambahan khusus Tutor
        ->group(function () {
            Route::get('/dashboard', [TutorDashboard::class, 'index'])->name('dashboard');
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
});


// Halaman untuk memasukkan kode OTP
Route::get('/verify-otp', [OtpVerificationController::class, 'show'])->name('otp.verify');

// Proses pengecekan kode OTP saat tombol diklik
Route::post('/verify-otp', [OtpVerificationController::class, 'check'])->name('otp.check');


// Rute Pemilihan Role
Route::get('/choose-role', [RoleSelectionController::class, 'show'])->name('role.selection');
Route::post('/choose-role', [RoleSelectionController::class, 'store'])->name('role.store');


Route::middleware('auth')->group(function () {
    // ... rute profile dll ...

    // Rute Pendaftaran Tutor
    Route::get('/apply-tutor', [TutorRegistrationController::class, 'create'])->name('tutor.register');
    Route::post('/apply-tutor', [TutorRegistrationController::class, 'store'])->name('tutor.register.store');
});

// Rute sementara untuk melihat UI Login Modern
Route::get('/login-modern', function () {
    return view('auth.login-modern');
})->name('login.modern');

require __DIR__ . '/auth.php';
