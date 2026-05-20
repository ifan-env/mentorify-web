<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChatController;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

// ══════════════════════════════════════════
// PUBLIC — tidak butuh login
// ══════════════════════════════════════════
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

// Broadcasting channel auth (butuh Sanctum)
Broadcast::routes(['middleware' => ['auth:sanctum']]);

// ══════════════════════════════════════════
// PROTECTED — butuh Sanctum token
// ══════════════════════════════════════════
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me',      [AuthController::class, 'me']);
    });

    // Chat
    Route::prefix('conversations')->group(function () {
        Route::get('/',                         [ChatController::class, 'index']);
        Route::post('/',                        [ChatController::class, 'store']);
        Route::get('/{conversation}',           [ChatController::class, 'show']);
        Route::get('/{conversation}/messages',  [ChatController::class, 'messages']);
        Route::post('/{conversation}/messages', [ChatController::class, 'sendMessage']);
        Route::post('/{conversation}/read',     [ChatController::class, 'markAsRead']);
    });

    Route::get('/unread-count', [ChatController::class, 'unreadCount']);
});
