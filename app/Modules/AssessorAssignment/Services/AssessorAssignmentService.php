<?php

namespace App\Modules\AssessorAssignment\Services;

use App\Modules\AssessorAssignment\Repositories\AssessorAssignmentRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class AssessorAssignmentService
{
    public function __construct(
        private readonly AssessorAssignmentRepository $repository
    ) {}

    public function listAll(): Collection
    {
        return $this->repository->allGroupedByStudent();
    }

    public function getStudentIdsForAssessor(int $assessorId): array
    {
        return $this->repository->getStudentIdsForAssessor($assessorId);
    }

    public function getAssessorCountForStudent(int $studentId): int
    {
        return $this->repository->getAssessorCountForStudent($studentId);
    }

    public function syncForStudent(int $studentId, array $assessorIds): void
    {
        $this->repository->syncForStudent($studentId, $assessorIds);

        Log::info('Assessor assigned to student', [
            'student_id' => $studentId,
            'assessor_ids' => $assessorIds,
        ]);
    }

    public function clearForStudent(int $studentId): void
    {
        $this->repository->clearForStudent($studentId);
        Log::info('Assessor assignments cleared for student', ['student_id' => $studentId]);
    }
}
