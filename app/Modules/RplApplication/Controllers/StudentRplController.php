<?php

namespace App\Modules\RplApplication\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Academic\Services\CourseService;
use App\Modules\RplApplication\Models\RplEvidence;
use App\Modules\RplApplication\Requests\SaveProfileRequest;
use App\Modules\RplApplication\Requests\StoreEvidenceRequest;
use App\Modules\RplApplication\Services\RplApplicationService;
use App\Modules\RplConfig\Services\RplConfigService;
use App\Modules\UserManagement\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentRplController extends Controller
{
    public function __construct(
        private readonly RplApplicationService $applicationService,
        private readonly CourseService $courseService,
        private readonly RplConfigService $configService
    ) {}

    public function index(): View
    {
        $student = auth()->user();
        if (! $student->hasRole(User::ROLE_MAHASISWA)) {
            abort(403);
        }

        $application = $this->applicationService->getOrCreateForStudent($student);
        $application->load([
            'evidences.course',
            'courseSelections',
            'educations',
            'trainings',
            'seminars',
            'awards',
            'organizations',
            'workExperiences',
        ]);

        return view('rpl-application::index', [
            'application' => $application,
            'courses' => $this->courseService->listForStudyProgram($student->study_program_id),
            'config' => $this->configService->getConfig(),
        ]);
    }

    public function saveProfile(SaveProfileRequest $request): RedirectResponse
    {
        $student = auth()->user();
        $application = $this->applicationService->getOrCreateForStudent($student);
        $this->ensureEvidenceEditable($application);

        $this->applicationService->saveProfile(
            $student,
            $request->safe()->except(['diploma_file']),
            $request->file('diploma_file')
        );

        return redirect()->route('student.rpl.index', ['step' => 1])
            ->with('success', 'Biodata, pendidikan, dan pekerjaan berhasil disimpan.');
    }

    public function storeHistory(Request $request, string $type): RedirectResponse
    {
        $student = auth()->user();
        if (! $student->hasRole(User::ROLE_MAHASISWA)) {
            abort(403);
        }

        $application = $this->applicationService->getOrCreateForStudent($student);
        $this->ensureEvidenceEditable($application);

        $config = $this->configService->getConfig();
        $maxKb = $config->max_upload_mb * 1024;
        $attachmentRules = [
            'attachment_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', "max:{$maxKb}"],
            'attachment_link' => $config->allow_drive_link ? ['nullable', 'url', 'max:500'] : ['prohibited'],
        ];

        $rules = array_merge(match ($type) {
            'educations' => ['school_name' => 'required|string|max:255', 'graduation_year' => 'required|string|max:10', 'major' => 'required|string|max:255'],
            'trainings' => ['year' => 'required|string|max:10', 'title' => 'required|string|max:1000', 'organizer' => 'required|string|max:255', 'duration' => 'required|string|max:100'],
            'seminars' => ['year' => 'required|string|max:10', 'title' => 'required|string|max:255', 'organizer' => 'required|string|max:255', 'role_status' => 'required|string|max:60'],
            'awards' => ['year' => 'required|string|max:10', 'title' => 'required|string|max:255', 'issuer' => 'required|string|max:255'],
            'organizations' => ['year' => 'required|string|max:10', 'name' => 'required|string|max:255', 'position' => 'required|string|max:100'],
            'work_experiences' => ['institution' => 'required|string|max:255', 'period' => 'required|string|max:100', 'position' => 'required|string|max:255', 'main_duties' => 'required|string|max:2000'],
            default => abort(404),
        }, $attachmentRules);

        $validated = $request->validate($rules);
        unset($validated['attachment_file']);

        $this->applicationService->addHistoryItem($student, $type, $validated, $request->file('attachment_file'));

        return redirect()->route('student.rpl.index', ['step' => 2, 'tab' => $type])
            ->with('success', 'Riwayat berhasil ditambahkan.');
    }

    public function destroyHistory(string $type, int $id): RedirectResponse
    {
        $student = auth()->user();
        if (! $student->hasRole(User::ROLE_MAHASISWA)) {
            abort(403);
        }

        $application = $this->applicationService->getOrCreateForStudent($student);
        $this->ensureEvidenceEditable($application);

        $this->applicationService->deleteHistoryItem($student, $type, $id);

        return redirect()->route('student.rpl.index', ['step' => 2, 'tab' => $type])
            ->with('success', 'Item riwayat dihapus.');
    }

    public function toggleCourse(Request $request): RedirectResponse
    {
        $student = auth()->user();
        if (! $student->hasRole(User::ROLE_MAHASISWA)) {
            abort(403);
        }

        $application = $this->applicationService->getOrCreateForStudent($student);
        $this->ensureEvidenceEditable($application);

        $data = $request->validate([
            'course_id' => [
                'required',
                \Illuminate\Validation\Rule::exists('courses', 'id')->where(function ($query) use ($student) {
                    $query->where('is_active', true);
                    if ($student->study_program_id !== null) {
                        $query->where('study_program_id', $student->study_program_id);
                    }
                }),
            ],
            'is_applying' => ['required', 'boolean'],
        ]);

        $this->applicationService->setCourseSelection($student, (int) $data['course_id'], (bool) $data['is_applying']);

        return redirect()->route('student.rpl.index', ['step' => 3, 'open_course' => $data['course_id']])
            ->with('success', $data['is_applying'] ? 'Mata kuliah ditandai untuk pengajuan konversi. Silakan unggah bukti.' : 'Mata kuliah ditandai tidak mengajukan konversi.');
    }

    public function storeEvidence(StoreEvidenceRequest $request): RedirectResponse
    {
        $student = auth()->user();
        $application = $this->applicationService->getOrCreateForStudent($student);
        $this->ensureEvidenceEditable($application);

        $this->applicationService->addEvidence(
            $student,
            $request->safe()->except(['evidence_file']),
            $request->file('evidence_file')
        );

        return redirect()->route('student.rpl.index', ['step' => 3])
            ->with('success', 'Bukti RPL berhasil ditambahkan.');
    }

    public function destroyEvidence(RplEvidence $evidence): RedirectResponse
    {
        $student = auth()->user();
        if (! $student->hasRole(User::ROLE_MAHASISWA) || $evidence->application?->student_id !== $student->id || ! $evidence->application?->isEditable()) {
            abort(403);
        }

        $this->applicationService->deleteEvidence($evidence);

        return redirect()->route('student.rpl.index', ['step' => 3])
            ->with('success', 'Bukti RPL dihapus.');
    }

    public function submit(): RedirectResponse
    {
        $student = auth()->user();
        if (! $student->hasRole(User::ROLE_MAHASISWA)) {
            abort(403);
        }

        $application = $this->applicationService->getOrCreateForStudent($student);
        $this->ensureEvidenceEditable($application);

        $this->applicationService->submitManual($student);

        return redirect()->route('student.rpl.index', ['step' => 4])
            ->with('success', 'Pengajuan RPL berhasil dikumpulkan.');
    }

    private function ensureEvidenceEditable($application): void
    {
        if (! $application->isEditable()) {
            abort(403, 'Pengajuan RPL sudah dikunci.');
        }

        if (! $this->configService->getConfig()->isWithinEvidenceWindow()) {
            abort(403, 'Di luar jadwal pengisian bukti RPL.');
        }
    }
}
