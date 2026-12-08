<?php

namespace App\Modules\RplConfig\Policies;

use App\Modules\UserManagement\Models\User;

class RplConfigPolicy
{
    public function manage(User $user): bool
    {
        return $user->hasRole(User::ROLE_ADMIN);
    }
}
