<?php

namespace App\Modules\AssessorAssignment\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\AssessorAssignment\Models\AssessorStudentAssignment;
use App\Modules\AssessorAssignment\Requests\SyncAssessorAssignmentRequest;
use App\Modules\AssessorAssignment\Services\AssessorAssignmentService;
use App\Modules\UserManagement\Models\User;
use App\Modules\UserManagement\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AssessorAssignmentController extends Controller
{
    public function __construct(
        private readonly AssessorAssignmentService $assignmentService,
        private readonly UserService $userService
    ) {}

    public function index(): View
    {
        Gate::authorize('manage', AssessorStudentAssignment::class);
        $actor = auth()->user();

        $students = $this->userService->listByRole(User::ROLE_MAHASISWA)
            ->filter(fn (User $s) => $actor->canAccessUnit($s))
            ->values();

        $assignments = $this->assignmentService->listAll()
            ->filter(fn ($a) => $actor->canAccessUnit($a->student))
            ->values();

        return view('assessor-assignment::index', [
            'assignments' => $assignments,
            'students' => $students,
            'assessors' => $this->userService->listByRole(User::ROLE_ASSESSOR),
            'assessorProfiles' => \App\Modules\Assessment\Models\AssessorProfile::all()->keyBy('user_id'),
        ]);
    }

    public function store(SyncAssessorAssignmentRequest $request): RedirectResponse
    {
        Gate::authorize('manage', AssessorStudentAssignment::class);

        $data = $request->validated();
        $student = $this->userService->findById((int) $data['student_id']);
        if (! auth()->user()->canAccessUnit($student)) {
            abort(403);
        }

        $this->assignmentService->syncForStudent((int) $data['student_id'], $data['assessor_ids']);

        return redirect()->route('admin.assessor-assignments.index')
            ->with('success', 'Pembagian assessor berhasil disimpan.');
    }

    public function destroy(User $student): RedirectResponse
    {
        Gate::authorize('manage', AssessorStudentAssignment::class);
        if (! auth()->user()->canAccessUnit($student)) {
            abort(403);
        }

        $this->assignmentService->clearForStudent($student->id);

        return redirect()->route('admin.assessor-assignments.index')
            ->with('success', 'Penugasan assessor mahasiswa berhasil dihapus.');
    }
}
