<?php

namespace App\Modules\RplConfig\Providers;

use App\Modules\RplConfig\Models\RplConfig;
use App\Modules\RplConfig\Policies\RplConfigPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class RplConfigServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../Views', 'rpl-config');
        Gate::policy(RplConfig::class, RplConfigPolicy::class);
    }
}
