<?php

use App\Modules\Impersonation\Controllers\ImpersonationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('admin/impersonate')
    ->name('admin.impersonate.')
    ->group(function () {
        Route::post('/leave', [ImpersonationController::class, 'leave'])->name('leave');
        Route::post('/{user}', [ImpersonationController::class, 'start'])->name('start');
    });
