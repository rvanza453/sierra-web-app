<?php

namespace App\Modules\Academic\Repositories;

use App\Modules\Academic\Models\StudyProgram;
use Illuminate\Database\Eloquent\Collection;

class StudyProgramRepository
{
    public function allWithFaculty(): Collection
    {
        return StudyProgram::with('faculty.university')->orderBy('name')->get();
    }

    public function create(array $data): StudyProgram
    {
        return StudyProgram::create($data);
    }

    public function update(StudyProgram $studyProgram, array $data): StudyProgram
    {
        $studyProgram->update($data);

        return $studyProgram;
    }

    public function delete(StudyProgram $studyProgram): void
    {
        $studyProgram->delete();
    }
}
