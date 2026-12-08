<?php

namespace App\Modules\Appeal\Providers;

use Illuminate\Support\ServiceProvider;

class AppealServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../Views', 'appeal');
    }
}
