<?php

namespace App\Modules\UserManagement\Policies;

use App\Modules\UserManagement\Models\User;

class UserPolicy
{
    public function manage(User $user): bool
    {
        return $user->hasRole(User::ROLE_ADMIN);
    }
}
