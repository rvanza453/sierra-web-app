<?php

namespace App\Modules\Academic\Services;

use App\Modules\Academic\Models\Faculty;
use App\Modules\Academic\Repositories\FacultyRepository;
use Illuminate\Database\Eloquent\Collection;

class FacultyService
{
    public function __construct(
        private readonly FacultyRepository $facultyRepository
    ) {}

    public function listAll(): Collection
    {
        return $this->facultyRepository->allWithUniversity();
    }

    public function store(array $data): Faculty
    {
        return $this->facultyRepository->create($data);
    }

    public function update(Faculty $faculty, array $data): Faculty
    {
        return $this->facultyRepository->update($faculty, $data);
    }

    public function destroy(Faculty $faculty): void
    {
        $this->facultyRepository->delete($faculty);
    }
}
