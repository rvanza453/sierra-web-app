<?php

namespace App\Modules\RplApplication\Repositories;

use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\RplApplication\Models\RplEvidence;
use Illuminate\Database\Eloquent\Collection;

class RplApplicationRepository
{
    public function firstOrCreateForStudent(int $studentId, ?string $defaultName = null): RplApplication
    {
        return RplApplication::firstOrCreate(
            ['student_id' => $studentId],
            ['full_name' => $defaultName, 'status' => RplApplication::STATUS_DRAFT]
        );
    }

    public function findById(int $id): ?RplApplication
    {
        return RplApplication::with(['student', 'evidences.course'])->find($id);
    }

    public function findByStudentId(int $studentId): ?RplApplication
    {
        return RplApplication::with(['evidences.course'])->where('student_id', $studentId)->first();
    }

    public function getByStudentIds(array $studentIds): Collection
    {
        return RplApplication::with(['student', 'evidences'])
            ->whereIn('student_id', $studentIds)
            ->where('status', '!=', RplApplication::STATUS_DRAFT)
            ->get();
    }

    public function getAllSubmittedOrBeyond(): Collection
    {
        return RplApplication::with(['student', 'assessments.assessor', 'assessments.course', 'finalGrades.course'])
            ->where('status', '!=', RplApplication::STATUS_DRAFT)
            ->orderByDesc('submitted_at')
            ->get();
    }

    public function addEvidence(RplApplication $application, array $data): RplEvidence
    {
        return $application->evidences()->create($data);
    }

    public function deleteEvidence(RplEvidence $evidence): void
    {
        $evidence->delete();
    }

    public function submitDrafts(): int
    {
        return RplApplication::where('status', RplApplication::STATUS_DRAFT)
            ->update([
                'status' => RplApplication::STATUS_SUBMITTED,
                'submitted_at' => now(),
                'is_auto_submitted' => true,
            ]);
    }
}
