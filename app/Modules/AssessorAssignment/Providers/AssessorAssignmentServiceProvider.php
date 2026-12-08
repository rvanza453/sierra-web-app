<?php

namespace App\Modules\AssessorAssignment\Providers;

use App\Modules\AssessorAssignment\Models\AssessorStudentAssignment;
use App\Modules\AssessorAssignment\Policies\AssessorAssignmentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AssessorAssignmentServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../Views', 'assessor-assignment');
        Gate::policy(AssessorStudentAssignment::class, AssessorAssignmentPolicy::class);
    }
}
