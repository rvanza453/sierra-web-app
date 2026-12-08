<?php

use App\Modules\RplConfig\Controllers\RplConfigController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('admin/config')
    ->name('admin.config.')
    ->group(function () {
        Route::get('/', [RplConfigController::class, 'edit'])->name('edit');
        Route::put('/', [RplConfigController::class, 'update'])->name('update');
    });
