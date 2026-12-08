<?php

namespace App\Modules\UserManagement\Services;

use App\Modules\UserManagement\Models\User;
use App\Modules\UserManagement\Repositories\UserRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        private readonly UserRepository $userRepository
    ) {}

    public function listAll(): Collection
    {
        return $this->userRepository->allOrdered();
    }

    public function listByRole(string $role): Collection
    {
        return $this->userRepository->getByRole($role);
    }

    public function findById(int $id): ?User
    {
        return $this->userRepository->findById($id);
    }

    public function store(array $data): User
    {
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->userRepository->create($data);
    }

    public function update(User $user, array $data): User
    {
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->userRepository->update($user, $data);
    }

    public function destroy(User $user): void
    {
        $this->userRepository->delete($user);
    }
}
