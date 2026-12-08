<?php

namespace App\Modules\Academic\Repositories;

use App\Modules\Academic\Models\Course;
use Illuminate\Database\Eloquent\Collection;

class CourseRepository
{
    public function allWithStudyProgram(): Collection
    {
        return Course::with(['studyProgram.faculty', 'cpmks'])->orderBy('code')->get();
    }

    public function getByStudyProgram(?int $studyProgramId): Collection
    {
        return Course::with('cpmks')
            ->when($studyProgramId, fn ($q) => $q->where('study_program_id', $studyProgramId))
            ->where('is_active', true)
            ->orderBy('code')
            ->get();
    }

    public function create(array $data): Course
    {
        return Course::create($data);
    }

    public function update(Course $course, array $data): Course
    {
        $course->update($data);

        return $course;
    }

    public function delete(Course $course): void
    {
        $course->delete();
    }
}
