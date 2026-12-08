<?php

use App\Modules\RplApplication\Controllers\FileAccessController;
use App\Modules\RplApplication\Controllers\StudentRplController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->get('/files/rpl/{type}/{id}', [FileAccessController::class, 'show'])
    ->name('rpl.files.show');

Route::middleware(['web', 'auth'])
    ->prefix('student/rpl')
    ->name('student.rpl.')
    ->group(function () {
        Route::get('/', [StudentRplController::class, 'index'])->name('index');
        Route::post('/profile', [StudentRplController::class, 'saveProfile'])->name('profile.save');
        Route::post('/history/{type}', [StudentRplController::class, 'storeHistory'])->name('history.store');
        Route::delete('/history/{type}/{id}', [StudentRplController::class, 'destroyHistory'])->name('history.destroy');
        Route::post('/courses/toggle', [StudentRplController::class, 'toggleCourse'])->name('courses.toggle');
        Route::post('/evidences', [StudentRplController::class, 'storeEvidence'])->name('evidences.store');
        Route::delete('/evidences/{evidence}', [StudentRplController::class, 'destroyEvidence'])->name('evidences.destroy');
        Route::post('/submit', [StudentRplController::class, 'submit'])->name('submit');
    });
