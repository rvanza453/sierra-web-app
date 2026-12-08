<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Requests\ChangePasswordRequest;
use App\Modules\Auth\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthPasswordChangeController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    public function edit(): View
    {
        return view('auth::change-password');
    }

    public function update(ChangePasswordRequest $request): RedirectResponse
    {
        $this->authService->changePassword($request->user(), $request->validated('password'));

        return back()->with('success', 'Kata sandi Anda berhasil diperbarui.');
    }
}
