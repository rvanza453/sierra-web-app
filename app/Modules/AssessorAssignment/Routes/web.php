<?php

use App\Modules\AssessorAssignment\Controllers\AssessorAssignmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('admin/assessor-assignments')
    ->name('admin.assessor-assignments.')
    ->group(function () {
        Route::get('/', [AssessorAssignmentController::class, 'index'])->name('index');
        Route::post('/', [AssessorAssignmentController::class, 'store'])->name('store');
        Route::delete('/{student}', [AssessorAssignmentController::class, 'destroy'])->name('destroy');
    });
