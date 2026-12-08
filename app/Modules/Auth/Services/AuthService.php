<?php

namespace App\Modules\Auth\Services;

use App\Modules\Auth\Repositories\AuthRepository;
use App\Modules\UserManagement\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        private readonly AuthRepository $authRepository
    ) {}

    public function attemptLogin(array $credentials, bool $remember = false): void
    {
        $user = $this->authRepository->findActiveByEmail($credentials['email']);

        if (! $user || ! Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'email' => __('Email atau kata sandi salah, atau akun tidak aktif.'),
            ]);
        }
    }

    public function logout(): void
    {
        Auth::logout();
    }

    public function sendPasswordResetLink(string $email): string
    {
        $user = $this->authRepository->findActiveByEmail($email);

        if ($user) {
            Password::broker()->sendResetLink(['email' => $user->email]);
            Log::info('Password reset link requested', ['user_id' => $user->id]);
        }

        // Generic response prevents email enumeration attacks
        return __('Jika email terdaftar dan aktif, tautan atur ulang kata sandi telah dikirim ke email Anda.');
    }

    public function resetPassword(array $data): string
    {
        $user = $this->authRepository->findActiveByEmail($data['email']);
        if (! $user) {
            throw ValidationException::withMessages([
                'email' => __('Tautan atur ulang kata sandi tidak valid atau akun tidak aktif.'),
            ]);
        }

        $status = Password::broker()->reset(
            [
                'email' => $data['email'],
                'password' => $data['password'],
                'password_confirmation' => $data['password_confirmation'] ?? $data['password'],
                'token' => $data['token'],
            ],
            function ($user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
                Log::info('User password reset completed', ['user_id' => $user->id]);
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => __($status),
            ]);
        }

        return __('Kata sandi berhasil diatur ulang. Silakan masuk dengan kata sandi baru.');
    }

    public function changePassword(User $user, string $newPassword): void
    {
        $user->forceFill([
            'password' => Hash::make($newPassword),
            'remember_token' => Str::random(60),
        ])->save();

        Log::info('User changed own password', ['user_id' => $user->id]);
    }
}
