<?php

namespace App\Modules\Assessment\Repositories;

use App\Modules\Assessment\Models\RplAssessment;
use App\Modules\Assessment\Models\RplFinalGrade;
use Illuminate\Database\Eloquent\Collection;

class AssessmentRepository
{
    public function upsertAssessment(int $applicationId, int $courseId, int $assessorId, array $scores): RplAssessment
    {
        return RplAssessment::updateOrCreate(
            [
                'rpl_application_id' => $applicationId,
                'course_id' => $courseId,
                'assessor_id' => $assessorId,
            ],
            $scores
        );
    }

    public function getAssessmentsForApplication(int $applicationId): Collection
    {
        return RplAssessment::with(['course', 'assessor'])
            ->where('rpl_application_id', $applicationId)
            ->get();
    }

    public function getCourseAverageScore(int $applicationId, int $courseId): float
    {
        return round((float) RplAssessment::where('rpl_application_id', $applicationId)
            ->where('course_id', $courseId)
            ->avg('final_score'), 2);
    }

    public function upsertFinalGrade(int $applicationId, int $courseId, float $finalScore, ?int $overrideBy = null): RplFinalGrade
    {
        return RplFinalGrade::updateOrCreate(
            [
                'rpl_application_id' => $applicationId,
                'course_id' => $courseId,
            ],
            [
                'final_score' => $finalScore,
                'override_by' => $overrideBy,
            ]
        );
    }

    public function getFinalGradesForApplication(int $applicationId): Collection
    {
        return RplFinalGrade::with('course')
            ->where('rpl_application_id', $applicationId)
            ->get();
    }
}
