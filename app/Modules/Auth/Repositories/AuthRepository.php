<?php

namespace App\Modules\Auth\Repositories;

use App\Modules\UserManagement\Models\User;

class AuthRepository
{
    public function findActiveByEmail(string $email): ?User
    {
        return User::where('email', $email)
            ->where('is_active', true)
            ->first();
    }
}
