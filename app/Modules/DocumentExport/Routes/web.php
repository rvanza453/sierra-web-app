<?php

use App\Modules\DocumentExport\Controllers\DocumentExportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('export')
    ->name('export.')
    ->group(function () {
        Route::get('/applications/{application}/{type}', [DocumentExportController::class, 'download'])->name('application.download');
        Route::get('/assessor-f04/{profile}', [DocumentExportController::class, 'downloadAssessorF04'])->name('assessor.f04');
    });
