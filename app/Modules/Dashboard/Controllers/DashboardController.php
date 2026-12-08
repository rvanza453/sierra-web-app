<?php

namespace App\Modules\Dashboard\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Appeal\Models\RplAppeal;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\RplConfig\Services\RplConfigService;
use App\Modules\UserManagement\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly RplConfigService $configService
    ) {}

    public function index(): View
    {
        $user = auth()->user();

        return view('dashboard::index', [
            'user' => $user,
            'config' => $this->configService->getConfig(),
            'stats' => $this->buildScopedStats($user),
        ]);
    }

    private function buildScopedStats(User $user): array
    {
        if (! $user->hasRole(User::ROLE_ADMIN, User::ROLE_ADMIN_FAKULTAS, User::ROLE_ADMIN_PRODI)) {
            return [
                'total_users' => 0,
                'submitted_apps' => 0,
                'pending_appeals' => 0,
            ];
        }

        $userQuery = User::query();
        $appQuery = RplApplication::where('status', '!=', RplApplication::STATUS_DRAFT);
        $appealQuery = RplAppeal::where('status', RplAppeal::STATUS_PENDING);

        if ($user->hasRole(User::ROLE_ADMIN_FAKULTAS) && $user->faculty_id !== null) {
            $userQuery->where('faculty_id', $user->faculty_id);
            $appQuery->whereHas('student', fn ($q) => $q->where('faculty_id', $user->faculty_id));
            $appealQuery->whereHas('student', fn ($q) => $q->where('faculty_id', $user->faculty_id));
        } elseif ($user->hasRole(User::ROLE_ADMIN_PRODI) && $user->study_program_id !== null) {
            $userQuery->where('study_program_id', $user->study_program_id);
            $appQuery->whereHas('student', fn ($q) => $q->where('study_program_id', $user->study_program_id));
            $appealQuery->whereHas('student', fn ($q) => $q->where('study_program_id', $user->study_program_id));
        }

        return [
            'total_users' => $userQuery->count(),
            'submitted_apps' => $appQuery->count(),
            'pending_appeals' => $appealQuery->count(),
        ];
    }
}
