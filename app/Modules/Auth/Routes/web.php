<?php

use App\Modules\Auth\Controllers\AuthController;
use App\Modules\Auth\Controllers\AuthPasswordChangeController;
use App\Modules\Auth\Controllers\AuthPasswordResetController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:5,1')
            ->name('login.attempt');

        Route::get('/forgot-password', [AuthPasswordResetController::class, 'showForgotForm'])
            ->name('password.request');
        Route::post('/forgot-password', [AuthPasswordResetController::class, 'sendResetLink'])
            ->middleware('throttle:5,1')
            ->name('password.email');

        Route::get('/reset-password/{token}', [AuthPasswordResetController::class, 'showResetForm'])
            ->name('password.reset');
        Route::post('/reset-password', [AuthPasswordResetController::class, 'reset'])
            ->middleware('throttle:5,1')
            ->name('password.update');
    });

    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/account/password', [AuthPasswordChangeController::class, 'edit'])->name('account.password.edit');
        Route::put('/account/password', [AuthPasswordChangeController::class, 'update'])->name('account.password.update');
    });
});
