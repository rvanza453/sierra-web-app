<?php

namespace App\Modules\Appeal\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Appeal\Models\RplAppeal;
use App\Modules\Appeal\Requests\DecideAppealRequest;
use App\Modules\Appeal\Requests\StoreAppealRequest;
use App\Modules\Appeal\Services\AppealService;
use App\Modules\Assessment\Services\AssessmentService;
use App\Modules\RplApplication\Services\RplApplicationService;
use App\Modules\RplConfig\Services\RplConfigService;
use App\Modules\UserManagement\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AppealController extends Controller
{
    public function __construct(
        private readonly AppealService $appealService,
        private readonly RplApplicationService $applicationService,
        private readonly AssessmentService $assessmentService,
        private readonly RplConfigService $configService
    ) {}

    public function studentIndex(): View
    {
        $student = auth()->user();
        if (! $student->hasRole(User::ROLE_MAHASISWA)) {
            abort(403);
        }

        $application = $this->applicationService->getOrCreateForStudent($student);
        $grades = $application->status === \App\Modules\RplApplication\Models\RplApplication::STATUS_PUBLISHED
            ? $this->assessmentService->getFinalGradesForApplication($application->id)
            : collect();

        return view('appeal::student.index', [
            'appeals' => $this->appealService->listForStudent($student->id),
            'grades' => $grades,
            'config' => $this->configService->getConfig(),
        ]);
    }

    public function store(StoreAppealRequest $request): RedirectResponse
    {
        if (! $this->configService->getConfig()->isWithinAppealWindow()) {
            abort(403, 'Pengajuan banding di luar jadwal yang ditetapkan.');
        }

        $this->appealService->submitAppeal(
            auth()->user(),
            $request->safe()->except(['appeal_file']),
            $request->file('appeal_file')
        );

        return redirect()->route('student.appeals.index')
            ->with('success', 'Pengajuan banding berhasil dikirim.');
    }

    public function adminIndex(): View
    {
        $actor = auth()->user();
        if (! $actor->hasRole(User::ROLE_ADMIN, User::ROLE_ADMIN_FAKULTAS, User::ROLE_ADMIN_PRODI)) {
            abort(403);
        }

        $appeals = $this->appealService->listAll()
            ->filter(fn (RplAppeal $appeal) => $actor->canAccessUnit($appeal->student))
            ->values();

        return view('appeal::admin.index', [
            'appeals' => $appeals,
        ]);
    }

    public function decide(DecideAppealRequest $request, RplAppeal $appeal): RedirectResponse
    {
        $appeal->loadMissing('student');
        if (! auth()->user()->canAccessUnit($appeal->student)) {
            abort(403);
        }

        $this->appealService->decide($appeal, auth()->user(), $request->validated());

        return redirect()->route('admin.appeals.index')
            ->with('success', 'Keputusan banding berhasil disimpan.');
    }
}
