<?php

namespace App\Modules\Academic\Services;

use App\Modules\Academic\Models\University;
use App\Modules\Academic\Repositories\UniversityRepository;
use Illuminate\Database\Eloquent\Collection;

class UniversityService
{
    public function __construct(
        private readonly UniversityRepository $universityRepository
    ) {}

    public function listAll(): Collection
    {
        return $this->universityRepository->allOrdered();
    }

    public function store(array $data): University
    {
        return $this->universityRepository->create($data);
    }

    public function update(University $university, array $data): University
    {
        return $this->universityRepository->update($university, $data);
    }

    public function destroy(University $university): void
    {
        $this->universityRepository->delete($university);
    }
}
