<?php

namespace App\Modules\Assessment\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Assessment\Services\AssessmentService;
use App\Modules\AssessorAssignment\Models\AssessorStudentAssignment;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\RplApplication\Services\RplApplicationService;
use App\Modules\RplConfig\Services\RplConfigService;
use App\Modules\UserManagement\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function __construct(
        private readonly RplApplicationService $applicationService,
        private readonly AssessmentService $assessmentService,
        private readonly RplConfigService $configService
    ) {}

    public function index(): View
    {
        $actor = auth()->user();
        if (! $actor->hasRole(User::ROLE_ADMIN, User::ROLE_ADMIN_FAKULTAS, User::ROLE_ADMIN_PRODI)) {
            abort(403);
        }

        $applications = $this->applicationService->listAllSubmittedOrBeyond()
            ->filter(fn (RplApplication $app) => $actor->canAccessUnit($app->student))
            ->values();

        $assignedCounts = AssessorStudentAssignment::selectRaw('student_id, count(*) as total')
            ->groupBy('student_id')
            ->pluck('total', 'student_id');

        $assignedAssessorsByStudent = AssessorStudentAssignment::with('assessor')
            ->get()
            ->groupBy('student_id');

        $assessorProfiles = \App\Modules\Assessment\Models\AssessorProfile::all()->keyBy('user_id');

        return view('assessment::verification.index', [
            'applications' => $applications,
            'config' => $this->configService->getConfig(),
            'assignedCounts' => $assignedCounts,
            'assignedAssessorsByStudent' => $assignedAssessorsByStudent,
            'assessorProfiles' => $assessorProfiles,
        ]);
    }

    public function verify(RplApplication $application): RedirectResponse
    {
        $this->authorizeApplicationAccess($application);
        $this->assessmentService->verifyApplication($application, auth()->user());

        return redirect()->route('admin.verification.index')
            ->with('success', 'Nilai berhasil diverifikasi.');
    }

    public function publish(RplApplication $application): RedirectResponse
    {
        $this->authorizeApplicationAccess($application);
        $ok = $this->assessmentService->publishApplication($application, auth()->user());

        if (! $ok) {
            return redirect()->route('admin.verification.index')
                ->with('error', 'Belum dapat di-publish: pastikan seluruh assessor yang ditugaskan sudah mengumpulkan penilaian dan nilai sudah diverifikasi.');
        }

        return redirect()->route('admin.verification.index')
            ->with('success', 'Nilai berhasil di-publish ke mahasiswa.');
    }

    public function unlockStudent(RplApplication $application): RedirectResponse
    {
        $this->authorizeApplicationAccess($application);
        $this->assessmentService->unlockStudentApplication($application, auth()->user());

        return redirect()->route('admin.verification.index')
            ->with('success', 'Pengajuan mahasiswa dibuka kembali ke status Draft.');
    }

    public function unlockAssessor(RplApplication $application, int $assessorId): RedirectResponse
    {
        $this->authorizeApplicationAccess($application);
        $this->assessmentService->unlockAssessorSubmission($application, $assessorId, auth()->user());

        return redirect()->route('admin.verification.index')
            ->with('success', 'Penilaian assessor dibuka kembali untuk diedit.');
    }

    private function authorizeApplicationAccess(RplApplication $application): void
    {
        $actor = auth()->user();
        $application->loadMissing('student');
        if (! $actor->hasRole(User::ROLE_ADMIN, User::ROLE_ADMIN_FAKULTAS, User::ROLE_ADMIN_PRODI) || ! $actor->canAccessUnit($application->student)) {
            abort(403);
        }
    }

    public function studentGrades(): View
    {
        if (! auth()->user()->hasRole(User::ROLE_MAHASISWA)) {
            abort(403);
        }

        $application = $this->applicationService->getOrCreateForStudent(auth()->user());
        $grades = $application->status === RplApplication::STATUS_PUBLISHED
            ? $this->assessmentService->getFinalGradesForApplication($application->id)
            : collect();

        return view('assessment::student.grades', [
            'application' => $application,
            'grades' => $grades,
        ]);
    }
}
