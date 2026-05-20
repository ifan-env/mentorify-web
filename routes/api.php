<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TutorController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\tutor\ProfileController;
use App\Http\Controllers\Api\EbookController;
use App\Http\Controllers\Api\BookingController;



// Route Terbuka
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']); // <-- Rute baru
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']); // <-- Rute baru
Route::post('/bookings', [BookingController::class, 'store']);

Route::get('/my-schedules/{studentId}', [
    BookingController::class,
    'mySchedules'
]);

Route::get('/tutors', [TutorController::class, 'index']);
Route::get('/tutors/{id}', [TutorController::class, 'show']);
Route::get('/ebooks', [EbookController::class, 'index']);

// Route Tertutup (Butuh Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/update-avatar', [AuthController::class, 'updateAvatar']);
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile/update', [ProfileController::class, 'update']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/checkout', [CheckoutController::class, 'process']);
});

// Webhook Midtrans (HARUS di luar auth, karena yang menembak ini server Midtrans)
Route::post('/midtrans-callback', [CheckoutController::class, 'callback']);
