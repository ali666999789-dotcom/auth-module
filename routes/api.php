<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/verify-code', [AuthController::class, 'verifyCode']);
        Route::post('/resend-code', [AuthController::class, 'resendCode']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});

// مثال لمسار محمي يتطلب توكن + بريد مؤكد
Route::middleware(['auth:sanctum', 'verified'])->get('/profile-secure', function (Request $request): JsonResponse {
    return response()->json([
        'message' => 'مرحباً بك في المسار المحمي للمستخدمين المؤكدين.',
        'user' => $request->user(),
    ]);
});