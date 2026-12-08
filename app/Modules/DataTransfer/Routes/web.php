<?php

use App\Modules\DataTransfer\Controllers\DataTransferController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('admin/data-transfer')
    ->name('admin.data-transfer.')
    ->group(function () {
        Route::get('/template/{entity}', [DataTransferController::class, 'template'])->name('template');
        Route::get('/export/{entity}', [DataTransferController::class, 'export'])->name('export');
        Route::post('/import/{entity}', [DataTransferController::class, 'import'])->name('import');
    });
