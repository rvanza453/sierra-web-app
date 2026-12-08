<?php

namespace App\Modules\Impersonation\Services;

use App\Modules\UserManagement\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class ImpersonationService
{
    private const SESSION_KEY = 'impersonator_id';

    public function start(User $admin, User $target): void
    {
        if (! Session::has(self::SESSION_KEY)) {
            Session::put(self::SESSION_KEY, $admin->id);
        }

        Auth::login($target);
        Session::regenerate();

        Log::info('User impersonation started', [
            'admin_id' => $admin->id,
            'target_user_id' => $target->id,
        ]);
    }

    public function leave(): void
    {
        $impersonatorId = Session::pull(self::SESSION_KEY);
        if (! $impersonatorId) {
            return;
        }

        $admin = User::find($impersonatorId);
        if ($admin) {
            Auth::login($admin);
            Session::regenerate();
            Log::info('User impersonation ended', ['admin_id' => $admin->id]);
        }
    }
}
