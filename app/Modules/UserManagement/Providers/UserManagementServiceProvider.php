<?php

namespace App\Modules\UserManagement\Providers;

use App\Modules\UserManagement\Models\User;
use App\Modules\UserManagement\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class UserManagementServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../Views', 'user-management');
        Gate::policy(User::class, UserPolicy::class);
    }
}
