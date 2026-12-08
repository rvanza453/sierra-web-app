<?php

namespace App\Modules\AssessorAssignment\Policies;

use App\Modules\UserManagement\Models\User;

class AssessorAssignmentPolicy
{
    public function manage(User $user): bool
    {
        return $user->hasRole(
            User::ROLE_ADMIN,
            User::ROLE_ADMIN_FAKULTAS,
            User::ROLE_ADMIN_PRODI
        );
    }
}
