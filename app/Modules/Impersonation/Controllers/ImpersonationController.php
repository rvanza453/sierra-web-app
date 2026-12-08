<?php

namespace App\Modules\Impersonation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Impersonation\Services\ImpersonationService;
use App\Modules\UserManagement\Models\User;
use Illuminate\Http\RedirectResponse;

class ImpersonationController extends Controller
{
    public function __construct(
        private readonly ImpersonationService $impersonationService
    ) {}

    public function start(User $user): RedirectResponse
    {
        $actor = auth()->user();

        if (! $actor->hasRole(User::ROLE_ADMIN, User::ROLE_ADMIN_FAKULTAS, User::ROLE_ADMIN_PRODI)) {
            abort(403);
        }

        if ($actor->id === $user->id || ! $user->is_active) {
            abort(403);
        }

        // Prevent privilege escalation and cross-unit impersonation
        if (! $actor->hasRole(User::ROLE_ADMIN)) {
            if (! $user->hasRole(User::ROLE_MAHASISWA, User::ROLE_ASSESSOR)) {
                abort(403);
            }

            if ($actor->hasRole(User::ROLE_ADMIN_FAKULTAS) && $user->faculty_id !== $actor->faculty_id) {
                abort(403);
            }

            if ($actor->hasRole(User::ROLE_ADMIN_PRODI) && $user->study_program_id !== $actor->study_program_id) {
                abort(403);
            }
        }

        $this->impersonationService->start($actor, $user);

        return redirect()->route('dashboard.index')
            ->with('success', "Sekarang masuk sebagai {$user->name}.");
    }

    public function leave(): RedirectResponse
    {
        $this->impersonationService->leave();

        return redirect()->route('dashboard.index')
            ->with('success', 'Kembali ke akun admin semula.');
    }
}
