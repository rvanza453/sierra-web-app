<?php

namespace App\Modules\Academic\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Requests\StoreStudyProgramRequest;
use App\Modules\Academic\Requests\UpdateStudyProgramRequest;
use App\Modules\Academic\Services\FacultyService;
use App\Modules\Academic\Services\StudyProgramService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function __construct(
        private readonly StudyProgramService $studyProgramService,
        private readonly FacultyService $facultyService
    ) {}

    public function index(): View
    {
        Gate::authorize('manage', StudyProgram::class);

        return view('academic::study_programs.index', [
            'studyPrograms' => $this->studyProgramService->listAll(),
            'faculties' => $this->facultyService->listAll(),
        ]);
    }

    public function store(StoreStudyProgramRequest $request): RedirectResponse
    {
        Gate::authorize('manage', StudyProgram::class);
        $this->studyProgramService->store($request->validated());

        return redirect()->route('admin.academic.study-programs.index')
            ->with('success', 'Program Studi berhasil ditambahkan.');
    }

    public function update(UpdateStudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        Gate::authorize('manage', StudyProgram::class);
        $this->studyProgramService->update($studyProgram, $request->validated());

        return redirect()->route('admin.academic.study-programs.index')
            ->with('success', 'Program Studi berhasil diperbarui.');
    }

    public function toggleStatus(StudyProgram $studyProgram): RedirectResponse
    {
        Gate::authorize('manage', StudyProgram::class);
        $this->studyProgramService->update($studyProgram, ['is_active' => ! $studyProgram->is_active]);

        return redirect()->route('admin.academic.study-programs.index')
            ->with('success', 'Status program studi berhasil diperbarui.');
    }
}
