<?php

namespace App\Modules\Assessment\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Assessment\Requests\StoreGradeRequest;
use App\Modules\Assessment\Services\AssessmentService;
use App\Modules\AssessorAssignment\Services\AssessorAssignmentService;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\RplApplication\Services\RplApplicationService;
use App\Modules\RplConfig\Services\RplConfigService;
use App\Modules\UserManagement\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AssessorController extends Controller
{
    public function __construct(
        private readonly AssessorAssignmentService $assignmentService,
        private readonly RplApplicationService $applicationService,
        private readonly AssessmentService $assessmentService,
        private readonly RplConfigService $configService
    ) {}

    public function index(): View|RedirectResponse
    {
        if (! auth()->user()->hasRole(User::ROLE_ASSESSOR)) {
            abort(403);
        }

        if (! \App\Modules\Assessment\Models\AssessorProfile::where('user_id', auth()->id())->exists()) {
            return redirect()->route('assessor.profile.edit')
                ->with('error', 'Silakan lengkapi Biodata Asesor (F04) terlebih dahulu sebelum melakukan penilaian.');
        }

        $studentIds = $this->assignmentService->getStudentIdsForAssessor(auth()->id());

        return view('assessment::assessor.index', [
            'applications' => $this->applicationService->listForAssessorStudents($studentIds),
        ]);
    }

    public function show(RplApplication $application): View
    {
        $this->authorizeAssignedAssessor($application);
        $application->load(['student', 'evidences.course.cpmks']);

        return view('assessment::assessor.show', [
            'application' => $application,
            'assessments' => $this->assessmentService->getAssessmentsForApplication($application->id),
        ]);
    }

    public function grade(StoreGradeRequest $request, RplApplication $application): RedirectResponse
    {
        $this->authorizeAssignedAssessor($application);
        $this->ensureAssessable($application);
        $validated = $request->validated();

        if (isset($validated['grades'])) {
            $savedCount = 0;
            foreach ($validated['grades'] as $item) {
                $hasScore = isset($item['final_score']) || (isset($item['score_v'], $item['score_a'], $item['score_t'], $item['score_m']));
                if (! $hasScore) {
                    continue;
                }
                $this->assessmentService->gradeCourse($application, auth()->user(), $item);
                $savedCount++;
            }

            return redirect()->route('assessor.applications.show', $application)
                ->with('success', "Berhasil menyimpan penilaian untuk {$savedCount} mata kuliah.");
        }

        $this->assessmentService->gradeCourse($application, auth()->user(), $validated);

        return redirect()->route('assessor.applications.show', $application)
            ->with('success', 'Nilai berhasil disimpan.');
    }

    public function submit(RplApplication $application): RedirectResponse
    {
        $this->authorizeAssignedAssessor($application);
        $this->ensureAssessable($application);
        $count = $this->assessmentService->submitForStudent($application, auth()->user());

        if ($count === 0) {
            return redirect()->route('assessor.applications.show', $application)
                ->with('error', 'Simpan minimal satu nilai mata kuliah sebelum mengumpulkan penilaian.');
        }

        return redirect()->route('assessor.applications.show', $application)
            ->with('success', 'Penilaian untuk mahasiswa ini berhasil dikumpulkan.');
    }

    private function authorizeAssignedAssessor(RplApplication $application): void
    {
        $user = auth()->user();
        if (! $user->hasRole(User::ROLE_ASSESSOR)) {
            abort(403);
        }

        $assignedStudentIds = $this->assignmentService->getStudentIdsForAssessor($user->id);
        if (! in_array($application->student_id, $assignedStudentIds, true)) {
            abort(403);
        }
    }

    private function ensureAssessable(RplApplication $application): void
    {
        if (! $this->configService->getConfig()->isWithinAssessmentWindow()) {
            abort(403, 'Penilaian di luar jadwal yang ditetapkan.');
        }

        if (! in_array($application->status, [RplApplication::STATUS_SUBMITTED, RplApplication::STATUS_ASSESSED, RplApplication::STATUS_VERIFIED], true)) {
            abort(403, 'Pengajuan mahasiswa belum dikumpulkan atau sudah dikunci.');
        }
    }
}
