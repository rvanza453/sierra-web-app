<?php

namespace App\Modules\Academic\Policies;

use App\Modules\UserManagement\Models\User;

class AcademicPolicy
{
    public function manage(User $user): bool
    {
        return $user->hasRole(User::ROLE_ADMIN);
    }
}
