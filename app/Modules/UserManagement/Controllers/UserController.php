<?php

namespace App\Modules\UserManagement\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Academic\Services\FacultyService;
use App\Modules\Academic\Services\StudyProgramService;
use App\Modules\UserManagement\Models\ActivityLog;
use App\Modules\UserManagement\Models\User;
use App\Modules\UserManagement\Requests\AdminResetPasswordRequest;
use App\Modules\UserManagement\Requests\StoreUserRequest;
use App\Modules\UserManagement\Requests\UpdateUserRequest;
use App\Modules\UserManagement\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
        private readonly FacultyService $facultyService,
        private readonly StudyProgramService $studyProgramService
    ) {}

    public function index(): View
    {
        Gate::authorize('manage', User::class);

        return view('user-management::index', [
            'users' => $this->userService->listAll(),
            'faculties' => $this->facultyService->listAll(),
            'studyPrograms' => $this->studyProgramService->listAll(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        Gate::authorize('manage', User::class);
        $this->userService->store($request->validated());

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        Gate::authorize('manage', User::class);
        if (auth()->id() === $user->id) {
            abort(403, 'Tidak dapat menonaktifkan akun sendiri.');
        }

        $this->userService->update($user, ['is_active' => ! $user->is_active]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Status user berhasil diperbarui.');
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('manage', User::class);
        $this->userService->update($user, $request->validated());

        return redirect()->route('admin.users.index')
            ->with('success', "Data user {$user->name} berhasil diperbarui.");
    }

    public function resetPassword(AdminResetPasswordRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('manage', User::class);
        $this->userService->update($user, ['password' => $request->validated('password')]);

        ActivityLog::record('admin_reset_password', $user, ['target_email' => $user->email]);
        Log::info('Admin reset user password', [
            'admin_id' => auth()->id(),
            'target_user_id' => $user->id,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Kata sandi untuk {$user->name} berhasil diatur ulang.");
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('manage', User::class);
        if (auth()->id() === $user->id) {
            abort(403, 'Tidak dapat menghapus akun sendiri.');
        }

        $this->userService->destroy($user);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
