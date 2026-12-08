<?php

namespace App\Modules\AssessorAssignment\Repositories;

use App\Modules\AssessorAssignment\Models\AssessorStudentAssignment;
use Illuminate\Database\Eloquent\Collection;

class AssessorAssignmentRepository
{
    public function allGroupedByStudent(): Collection
    {
        return AssessorStudentAssignment::with(['student', 'assessor'])->get();
    }

    public function getStudentIdsForAssessor(int $assessorId): array
    {
        return AssessorStudentAssignment::where('assessor_id', $assessorId)
            ->pluck('student_id')
            ->all();
    }

    public function getAssessorCountForStudent(int $studentId): int
    {
        return AssessorStudentAssignment::where('student_id', $studentId)->count();
    }

    public function syncForStudent(int $studentId, array $assessorIds): void
    {
        AssessorStudentAssignment::where('student_id', $studentId)->delete();

        foreach (array_unique($assessorIds) as $assessorId) {
            AssessorStudentAssignment::create([
                'student_id' => $studentId,
                'assessor_id' => $assessorId,
            ]);
        }
    }

    public function clearForStudent(int $studentId): void
    {
        AssessorStudentAssignment::where('student_id', $studentId)->delete();
    }
}
