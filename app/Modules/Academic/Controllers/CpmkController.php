<?php

namespace App\Modules\Academic\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Academic\Models\Cpmk;
use App\Modules\Academic\Requests\StoreCpmkRequest;
use App\Modules\Academic\Requests\UpdateCpmkRequest;
use App\Modules\Academic\Services\CourseService;
use App\Modules\Academic\Services\CpmkService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CpmkController extends Controller
{
    public function __construct(
        private readonly CpmkService $cpmkService,
        private readonly CourseService $courseService
    ) {}

    public function index(): View
    {
        Gate::authorize('manage', Cpmk::class);

        return view('academic::cpmks.index', [
            'cpmks' => $this->cpmkService->listAll(),
            'courses' => $this->courseService->listAll(),
        ]);
    }

    public function store(StoreCpmkRequest $request): RedirectResponse
    {
        Gate::authorize('manage', Cpmk::class);
        $this->cpmkService->store($request->validated());

        return redirect()->route('admin.academic.cpmks.index')
            ->with('success', 'CPMK berhasil ditambahkan.');
    }

    public function update(UpdateCpmkRequest $request, Cpmk $cpmk): RedirectResponse
    {
        Gate::authorize('manage', Cpmk::class);
        $this->cpmkService->update($cpmk, $request->validated());

        return redirect()->route('admin.academic.cpmks.index')
            ->with('success', 'CPMK berhasil diperbarui.');
    }

    public function toggleStatus(Cpmk $cpmk): RedirectResponse
    {
        Gate::authorize('manage', Cpmk::class);
        $this->cpmkService->update($cpmk, ['is_active' => ! $cpmk->is_active]);

        return redirect()->route('admin.academic.cpmks.index')
            ->with('success', 'Status CPMK berhasil diperbarui.');
    }

    public function destroy(Cpmk $cpmk): RedirectResponse
    {
        Gate::authorize('manage', Cpmk::class);
        $this->cpmkService->destroy($cpmk);

        return redirect()->route('admin.academic.cpmks.index')
            ->with('success', 'CPMK berhasil dihapus.');
    }
}
