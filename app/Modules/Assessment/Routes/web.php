<?php

use App\Modules\Assessment\Controllers\AssessorController;
use App\Modules\Assessment\Controllers\AssessorProfileController;
use App\Modules\Assessment\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::prefix('assessor')->name('assessor.')->group(function () {
        Route::get('/profile', [AssessorProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [AssessorProfileController::class, 'update'])->name('profile.update');

        Route::prefix('applications')->name('applications.')->group(function () {
            Route::get('/', [AssessorController::class, 'index'])->name('index');
            Route::get('/{application}', [AssessorController::class, 'show'])->name('show');
            Route::post('/{application}/grade', [AssessorController::class, 'grade'])->name('grade');
            Route::post('/{application}/submit', [AssessorController::class, 'submit'])->name('submit');
        });
    });

    Route::prefix('admin/verification')->name('admin.verification.')->group(function () {
        Route::get('/', [VerificationController::class, 'index'])->name('index');
        Route::post('/{application}/verify', [VerificationController::class, 'verify'])->name('verify');
        Route::post('/{application}/publish', [VerificationController::class, 'publish'])->name('publish');
        Route::post('/{application}/unlock-student', [VerificationController::class, 'unlockStudent'])->name('unlock-student');
        Route::post('/{application}/unlock-assessor/{assessorId}', [VerificationController::class, 'unlockAssessor'])->name('unlock-assessor');
    });

    Route::get('/student/grades', [VerificationController::class, 'studentGrades'])->name('student.grades.index');
});
