<?php

namespace App\Modules\DocumentExport\Providers;

use Illuminate\Support\ServiceProvider;

class DocumentExportServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../Views', 'document-export');
    }
}
