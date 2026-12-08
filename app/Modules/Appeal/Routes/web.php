<?php

use App\Modules\Appeal\Controllers\AppealController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::prefix('student/appeals')->name('student.appeals.')->group(function () {
        Route::get('/', [AppealController::class, 'studentIndex'])->name('index');
        Route::post('/', [AppealController::class, 'store'])->name('store');
    });

    Route::prefix('admin/appeals')->name('admin.appeals.')->group(function () {
        Route::get('/', [AppealController::class, 'adminIndex'])->name('index');
        Route::post('/{appeal}/decide', [AppealController::class, 'decide'])->name('decide');
    });
});
