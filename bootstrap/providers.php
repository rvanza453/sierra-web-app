<?php

use App\Modules\Academic\Providers\AcademicServiceProvider;
use App\Modules\Appeal\Providers\AppealServiceProvider;
use App\Modules\Assessment\Providers\AssessmentServiceProvider;
use App\Modules\AssessorAssignment\Providers\AssessorAssignmentServiceProvider;
use App\Modules\Auth\Providers\AuthServiceProvider;
use App\Modules\Dashboard\Providers\DashboardServiceProvider;
use App\Modules\DataTransfer\Providers\DataTransferServiceProvider;
use App\Modules\DocumentExport\Providers\DocumentExportServiceProvider;
use App\Modules\Impersonation\Providers\ImpersonationServiceProvider;
use App\Modules\RplApplication\Providers\RplApplicationServiceProvider;
use App\Modules\RplConfig\Providers\RplConfigServiceProvider;
use App\Modules\UserManagement\Providers\UserManagementServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    AuthServiceProvider::class,
    DashboardServiceProvider::class,
    RplConfigServiceProvider::class,
    AcademicServiceProvider::class,
    UserManagementServiceProvider::class,
    DataTransferServiceProvider::class,
    AssessorAssignmentServiceProvider::class,
    ImpersonationServiceProvider::class,
    RplApplicationServiceProvider::class,
    AssessmentServiceProvider::class,
    AppealServiceProvider::class,
    DocumentExportServiceProvider::class,
];
