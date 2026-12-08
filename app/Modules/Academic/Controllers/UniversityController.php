<?php

namespace App\Modules\Academic\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Academic\Models\University;
use App\Modules\Academic\Requests\StoreUniversityRequest;
use App\Modules\Academic\Requests\UpdateUniversityRequest;
use App\Modules\Academic\Services\UniversityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UniversityController extends Controller
{
    public function __construct(
        private readonly UniversityService $universityService
    ) {}

    public function index(): View
    {
        Gate::authorize('manage', University::class);

        return view('academic::universities.index', [
            'universities' => $this->universityService->listAll(),
        ]);
    }

    public function store(StoreUniversityRequest $request): RedirectResponse
    {
        Gate::authorize('manage', University::class);
        $this->universityService->store($request->validated());

        return redirect()->route('admin.academic.universities.index')
            ->with('success', 'Universitas berhasil ditambahkan.');
    }

    public function update(UpdateUniversityRequest $request, University $university): RedirectResponse
    {
        Gate::authorize('manage', University::class);
        $this->universityService->update($university, $request->validated());

        return redirect()->route('admin.academic.universities.index')
            ->with('success', 'Universitas berhasil diperbarui.');
    }

    public function toggleStatus(University $university): RedirectResponse
    {
        Gate::authorize('manage', University::class);
        $this->universityService->update($university, ['is_active' => ! $university->is_active]);

        return redirect()->route('admin.academic.universities.index')
            ->with('success', 'Status universitas berhasil diperbarui.');
    }
}
