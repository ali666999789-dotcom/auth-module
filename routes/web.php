<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\VerificationCodeController;
use Illuminate\Http\Request;
use App\Http\Controllers\GoogleAuthController;

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/dashboard', function (Request $request) {
    if (! $request->user()->hasVerifiedEmail()) {
        return redirect()->route('verification.code.notice')
            ->with('status', 'يرجى تأكيد بريدك الإلكتروني أولاً.');
    }

    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/verify-code', [VerificationCodeController::class, 'show'])->name('verification.code.notice');
    Route::post('/verify-code', [VerificationCodeController::class, 'verify'])->name('verification.code.verify');
});
Route::post('/verify-code/resend', [VerificationCodeController::class, 'resend'])
    ->name('verification.code.resend');
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');