<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TutorController;
use App\Http\Controllers\Api\CheckoutController;


// Route Terbuka
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']); // <-- Rute baru
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']); // <-- Rute baru

// Route Tertutup (Butuh Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::get('/tutors', [TutorController::class, 'index']);
    Route::get('/tutors/{id}', [TutorController::class, 'show']);
    Route::post('/checkout', [CheckoutController::class, 'process']);
});

// Webhook Midtrans (HARUS di luar auth, karena yang menembak ini server Midtrans)
Route::post('/midtrans-callback', [CheckoutController::class, 'callback']);
