<?php

namespace App\Modules\Academic\Providers;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Models\Cpmk;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Models\University;
use App\Modules\Academic\Policies\AcademicPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AcademicServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../Views', 'academic');

        Gate::policy(University::class, AcademicPolicy::class);
        Gate::policy(Faculty::class, AcademicPolicy::class);
        Gate::policy(StudyProgram::class, AcademicPolicy::class);
        Gate::policy(Course::class, AcademicPolicy::class);
        Gate::policy(Cpmk::class, AcademicPolicy::class);
    }
}
