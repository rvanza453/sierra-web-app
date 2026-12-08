<?php

namespace App\Modules\RplConfig\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\RplConfig\Models\RplConfig;
use App\Modules\RplConfig\Requests\UpdateRplConfigRequest;
use App\Modules\RplConfig\Services\RplConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RplConfigController extends Controller
{
    public function __construct(
        private readonly RplConfigService $rplConfigService
    ) {}

    public function edit(): View
    {
        Gate::authorize('manage', RplConfig::class);

        return view('rpl-config::edit', [
            'config' => $this->rplConfigService->getConfig(),
        ]);
    }

    public function update(UpdateRplConfigRequest $request): RedirectResponse
    {
        Gate::authorize('manage', RplConfig::class);

        $this->rplConfigService->updateConfig($request->validated());

        return redirect()
            ->route('admin.config.edit')
            ->with('success', 'Konfigurasi sistem dan jadwal terpadu berhasil disimpan.');
    }
}
