<?php

use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\Auth\WebProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [WebAuthController::class, 'createRegistration'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register']);

    Route::get('/login', [WebAuthController::class, 'createLogin'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login']);

    Route::get('/forgot-password', [WebAuthController::class, 'createPasswordResetLink'])->name('password.request');
    Route::post('/forgot-password', [WebAuthController::class, 'sendPasswordResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [WebAuthController::class, 'createPasswordReset'])->name('password.reset');
    Route::post('/reset-password', [WebAuthController::class, 'resetPassword'])->name('password.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [WebAuthController::class, 'dashboard'])
        ->middleware('verified')
        ->name('dashboard');

    Route::get('/verify-email', [WebAuthController::class, 'verificationNotice'])->name('verification.notice');
    Route::get('/verify-email/{id}/{hash}', [WebAuthController::class, 'verifyEmail'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [WebAuthController::class, 'sendVerificationNotification'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('/confirm-password', [WebAuthController::class, 'createPasswordConfirmation'])->name('password.confirm');
    Route::post('/confirm-password', [WebAuthController::class, 'confirmPassword']);
    Route::put('/password', [WebProfileController::class, 'updatePassword'])->name('password.update');
    Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [WebProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [WebProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [WebProfileController::class, 'destroy'])->name('profile.destroy');
});
