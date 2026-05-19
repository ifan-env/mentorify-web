<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TutorController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\tutor\ProfileController;
use App\Http\Controllers\Api\tutor\WalletController;



// Route Terbuka
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']); // <-- Rute baru
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']); // <-- Rute baru

Route::get('/tutors', [TutorController::class, 'index']);
Route::get('/tutors/{id}', [TutorController::class, 'show']);

// Route Tertutup (Butuh Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/update-avatar', [AuthController::class, 'updateAvatar']);
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile/update', [ProfileController::class, 'update']);
    Route::get('/tutor/balance', [WalletController::class, 'getBalance']);
    Route::get('/tutor/schedule', [\App\Http\Controllers\Api\tutor\ScheduleController::class, 'getSchedules']);
    Route::post('/tutor/schedule', [\App\Http\Controllers\Api\tutor\ScheduleController::class, 'store']);
    Route::delete('/tutor/schedule/{id}', [\App\Http\Controllers\Api\tutor\ScheduleController::class, 'destroy']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/checkout', [CheckoutController::class, 'process']);

    // Withdrawal Routes
    Route::get('/withdrawals', [\App\Http\Controllers\Api\WithdrawalController::class, 'index']);
    Route::post('/withdrawals', [\App\Http\Controllers\Api\WithdrawalController::class, 'store']);
});

// Webhook Midtrans (HARUS di luar auth, karena yang menembak ini server Midtrans)
Route::post('/midtrans-callback', [CheckoutController::class, 'callback']);
