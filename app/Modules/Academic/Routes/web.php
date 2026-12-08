<?php

use App\Modules\Academic\Controllers\CourseController;
use App\Modules\Academic\Controllers\CpmkController;
use App\Modules\Academic\Controllers\FacultyController;
use App\Modules\Academic\Controllers\StudyProgramController;
use App\Modules\Academic\Controllers\UniversityController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('admin/academic')
    ->name('admin.academic.')
    ->group(function () {
        Route::resource('universities', UniversityController::class)->only(['index', 'store', 'update']);
        Route::patch('universities/{university}/toggle-status', [UniversityController::class, 'toggleStatus'])->name('universities.toggle');

        Route::resource('faculties', FacultyController::class)->only(['index', 'store', 'update']);
        Route::patch('faculties/{faculty}/toggle-status', [FacultyController::class, 'toggleStatus'])->name('faculties.toggle');

        Route::resource('study-programs', StudyProgramController::class)->only(['index', 'store', 'update']);
        Route::patch('study-programs/{studyProgram}/toggle-status', [StudyProgramController::class, 'toggleStatus'])->name('study-programs.toggle');

        Route::resource('courses', CourseController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::patch('courses/{course}/toggle-status', [CourseController::class, 'toggleStatus'])->name('courses.toggle');

        Route::resource('cpmks', CpmkController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::patch('cpmks/{cpmk}/toggle-status', [CpmkController::class, 'toggleStatus'])->name('cpmks.toggle');
    });
