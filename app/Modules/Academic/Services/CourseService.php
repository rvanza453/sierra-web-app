<?php

namespace App\Modules\Academic\Services;

use App\Modules\Academic\Models\Course;
use App\Modules\Academic\Repositories\CourseRepository;
use Illuminate\Database\Eloquent\Collection;

class CourseService
{
    public function __construct(
        private readonly CourseRepository $courseRepository
    ) {}

    public function listAll(): Collection
    {
        return $this->courseRepository->allWithStudyProgram();
    }

    public function listForStudyProgram(?int $studyProgramId): Collection
    {
        return $this->courseRepository->getByStudyProgram($studyProgramId);
    }

    public function store(array $data): Course
    {
        return $this->courseRepository->create($data);
    }

    public function update(Course $course, array $data): Course
    {
        return $this->courseRepository->update($course, $data);
    }

    public function destroy(Course $course): void
    {
        $this->courseRepository->delete($course);
    }
}
