<?php

namespace App\Modules\UserManagement\Repositories;

use App\Modules\UserManagement\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserRepository
{
    public function allOrdered(): Collection
    {
        return User::orderBy('name')->get();
    }

    public function getByRole(string $role): Collection
    {
        return User::where('role', $role)->where('is_active', true)->orderBy('name')->get();
    }

    public function findById(int $id): ?User
    {
        return User::find($id);
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function update(User $user, array $data): User
    {
        $user->update($data);

        return $user;
    }

    public function delete(User $user): void
    {
        $user->delete();
    }
}
