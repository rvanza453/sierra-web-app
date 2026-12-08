<?php

namespace App\Modules\RplApplication\Providers;

use App\Modules\RplApplication\Commands\AutoSubmitRplCommand;
use Illuminate\Support\ServiceProvider;

class RplApplicationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../Views', 'rpl-application');

        if ($this->app->runningInConsole()) {
            $this->commands([
                AutoSubmitRplCommand::class,
            ]);
        }
    }
}
