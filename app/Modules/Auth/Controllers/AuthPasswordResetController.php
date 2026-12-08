<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Requests\ForgotPasswordRequest;
use App\Modules\Auth\Requests\ResetPasswordRequest;
use App\Modules\Auth\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthPasswordResetController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    public function showForgotForm(): View
    {
        return view('auth::forgot-password');
    }

    public function sendResetLink(ForgotPasswordRequest $request): RedirectResponse
    {
        $message = $this->authService->sendPasswordResetLink($request->validated('email'));

        return back()->with('status', $message);
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('auth::reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function reset(ResetPasswordRequest $request): RedirectResponse
    {
        $message = $this->authService->resetPassword($request->validated());

        return redirect()->route('login')->with('status', $message);
    }
}
