<?php

namespace App\Modules\Academic\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Requests\StoreCourseRequest;
use App\Modules\Academic\Requests\UpdateCourseRequest;
use App\Modules\Academic\Services\CourseService;
use App\Modules\Academic\Services\StudyProgramService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function __construct(
        private readonly CourseService $courseService,
        private readonly StudyProgramService $studyProgramService
    ) {}

    public function index(): View
    {
        Gate::authorize('manage', Course::class);

        return view('academic::courses.index', [
            'courses' => $this->courseService->listAll(),
            'studyPrograms' => $this->studyProgramService->listAll(),
        ]);
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        Gate::authorize('manage', Course::class);
        $this->courseService->store($request->validated());

        return redirect()->route('admin.academic.courses.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage', Course::class);
        $this->courseService->update($course, $request->validated());

        return redirect()->route('admin.academic.courses.index')
            ->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function toggleStatus(Course $course): RedirectResponse
    {
        Gate::authorize('manage', Course::class);
        $this->courseService->update($course, ['is_active' => ! $course->is_active]);

        return redirect()->route('admin.academic.courses.index')
            ->with('success', 'Status mata kuliah berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage', Course::class);
        $this->courseService->destroy($course);

        return redirect()->route('admin.academic.courses.index')
            ->with('success', 'Mata kuliah berhasil dihapus.');
    }
}
