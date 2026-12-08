<?php

namespace App\Modules\Academic\Services;

use App\Modules\Academic\Models\StudyProgram;
use App\Modules\Academic\Repositories\StudyProgramRepository;
use Illuminate\Database\Eloquent\Collection;

class StudyProgramService
{
    public function __construct(
        private readonly StudyProgramRepository $studyProgramRepository
    ) {}

    public function listAll(): Collection
    {
        return $this->studyProgramRepository->allWithFaculty();
    }

    public function store(array $data): StudyProgram
    {
        return $this->studyProgramRepository->create($data);
    }

    public function update(StudyProgram $studyProgram, array $data): StudyProgram
    {
        return $this->studyProgramRepository->update($studyProgram, $data);
    }

    public function destroy(StudyProgram $studyProgram): void
    {
        $this->studyProgramRepository->delete($studyProgram);
    }
}
