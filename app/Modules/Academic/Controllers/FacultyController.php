<?php

namespace App\Modules\Academic\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Requests\StoreFacultyRequest;
use App\Modules\Academic\Requests\UpdateFacultyRequest;
use App\Modules\Academic\Services\FacultyService;
use App\Modules\Academic\Services\UniversityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FacultyController extends Controller
{
    public function __construct(
        private readonly FacultyService $facultyService,
        private readonly UniversityService $universityService
    ) {}

    public function index(): View
    {
        Gate::authorize('manage', Faculty::class);

        return view('academic::faculties.index', [
            'faculties' => $this->facultyService->listAll(),
            'universities' => $this->universityService->listAll(),
        ]);
    }

    public function store(StoreFacultyRequest $request): RedirectResponse
    {
        Gate::authorize('manage', Faculty::class);
        $this->facultyService->store($request->validated());

        return redirect()->route('admin.academic.faculties.index')
            ->with('success', 'Fakultas berhasil ditambahkan.');
    }

    public function update(UpdateFacultyRequest $request, Faculty $faculty): RedirectResponse
    {
        Gate::authorize('manage', Faculty::class);
        $this->facultyService->update($faculty, $request->validated());

        return redirect()->route('admin.academic.faculties.index')
            ->with('success', 'Fakultas berhasil diperbarui.');
    }

    public function toggleStatus(Faculty $faculty): RedirectResponse
    {
        Gate::authorize('manage', Faculty::class);
        $this->facultyService->update($faculty, ['is_active' => ! $faculty->is_active]);

        return redirect()->route('admin.academic.faculties.index')
            ->with('success', 'Status fakultas berhasil diperbarui.');
    }
}
