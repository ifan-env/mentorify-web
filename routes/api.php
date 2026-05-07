<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

// Route tanpa token
Route::post('/login', [AuthController::class, 'login']);

// Route pake token
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Ambil data user mau login
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
