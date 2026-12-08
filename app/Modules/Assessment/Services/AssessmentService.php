<?php

namespace App\Modules\Assessment\Services;

use App\Modules\Assessment\Models\RplAssessment;
use App\Modules\Assessment\Repositories\AssessmentRepository;
use App\Modules\AssessorAssignment\Services\AssessorAssignmentService;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\RplApplication\Services\RplApplicationService;
use App\Modules\UserManagement\Models\ActivityLog;
use App\Modules\UserManagement\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class AssessmentService
{
    public function __construct(
        private readonly AssessmentRepository $repository,
        private readonly RplApplicationService $applicationService,
        private readonly AssessorAssignmentService $assignmentService
    ) {}

    public function gradeCourse(RplApplication $application, User $assessor, array $data): RplAssessment
    {
        $alreadySubmitted = $this->repository->getAssessmentsForApplication($application->id)
            ->where('assessor_id', $assessor->id)
            ->whereNotNull('submitted_at')
            ->isNotEmpty();

        if ($alreadySubmitted) {
            abort(403, 'Penilaian untuk mahasiswa ini sudah dikumpulkan.');
        }

        $hasVatm = isset($data['score_v'], $data['score_a'], $data['score_t'], $data['score_m']);
        $hasFinal = isset($data['final_score']);

        if ($hasVatm) {
            $v = (float) $data['score_v'];
            $a = (float) $data['score_a'];
            $t = (float) $data['score_t'];
            $m = (float) $data['score_m'];
            $avgVatm = round(($v + $a + $t + $m) / 4, 2);

            if ($hasFinal && round((float) $data['final_score'], 2) !== $avgVatm) {
                $finalScore = round((float) $data['final_score'], 2);
                $v = $a = $t = $m = $finalScore;
            } else {
                $finalScore = $avgVatm;
            }
        } else {
            $finalScore = round((float) $data['final_score'], 2);
            $v = $a = $t = $m = $finalScore;
        }

        $assessment = $this->repository->upsertAssessment($application->id, (int) $data['course_id'], $assessor->id, [
            'score_v' => $v,
            'score_a' => $a,
            'score_t' => $t,
            'score_m' => $m,
            'final_score' => $finalScore,
            'assessor_comment' => $data['assessor_comment'] ?? null,
        ]);

        // Recalculate multi-assessor average into rpl_final_grades
        $avg = $this->repository->getCourseAverageScore($application->id, (int) $data['course_id']);
        $this->repository->upsertFinalGrade($application->id, (int) $data['course_id'], $avg);

        if ($application->status === RplApplication::STATUS_SUBMITTED) {
            $this->applicationService->markStatus($application, RplApplication::STATUS_ASSESSED);
        }

        Log::info('Assessor saved course grade', [
            'application_id' => $application->id,
            'course_id' => $data['course_id'],
            'assessor_id' => $assessor->id,
            'final_score' => $finalScore,
            'multi_assessor_avg' => $avg,
        ]);

        return $assessment;
    }

    public function submitForStudent(RplApplication $application, User $assessor): int
    {
        $count = \App\Modules\Assessment\Models\RplAssessment::where('rpl_application_id', $application->id)
            ->where('assessor_id', $assessor->id)
            ->update(['submitted_at' => now()]);

        if ($count > 0) {
            Log::info('Assessor submitted evaluation for student', [
                'application_id' => $application->id,
                'assessor_id' => $assessor->id,
                'courses_count' => $count,
            ]);
        }

        return $count;
    }

    public function unlockStudentApplication(RplApplication $application, User $admin): void
    {
        if ($application->status === RplApplication::STATUS_PUBLISHED) {
            abort(403, 'Pengajuan yang sudah di-publish tidak dapat dibuka kembali.');
        }

        $this->applicationService->markStatus($application, RplApplication::STATUS_DRAFT, [
            'submitted_at' => null,
            'is_auto_submitted' => false,
            'verified_at' => null,
            'verified_by' => null,
        ]);

        ActivityLog::record('unlock_student_application', $application);
        Log::info('Admin unlocked student RPL application back to draft', [
            'application_id' => $application->id,
            'unlocked_by' => $admin->id,
        ]);
    }

    public function unlockAssessorSubmission(RplApplication $application, int $assessorId, User $admin): void
    {
        RplAssessment::where('rpl_application_id', $application->id)
            ->where('assessor_id', $assessorId)
            ->update(['submitted_at' => null]);

        if ($application->status === RplApplication::STATUS_VERIFIED) {
            $this->applicationService->markStatus($application, RplApplication::STATUS_ASSESSED, [
                'verified_at' => null,
                'verified_by' => null,
            ]);
        }

        ActivityLog::record('unlock_assessor_submission', $application, ['assessor_id' => $assessorId]);
        Log::info('Admin unlocked assessor submission', [
            'application_id' => $application->id,
            'assessor_id' => $assessorId,
            'unlocked_by' => $admin->id,
        ]);
    }

    public function getAssessmentsForApplication(int $applicationId): Collection
    {
        return $this->repository->getAssessmentsForApplication($applicationId);
    }

    public function getFinalGradesForApplication(int $applicationId): Collection
    {
        return $this->repository->getFinalGradesForApplication($applicationId);
    }

    public function overrideFinalGrade(int $applicationId, int $courseId, float $newScore, int $adminId): void
    {
        $this->repository->upsertFinalGrade($applicationId, $courseId, $newScore, $adminId);
        ActivityLog::record('override_final_grade', null, [
            'rpl_application_id' => $applicationId,
            'course_id' => $courseId,
            'new_score' => $newScore,
        ]);
    }

    public function verifyApplication(RplApplication $application, User $admin): void
    {
        if (! in_array($application->status, [RplApplication::STATUS_SUBMITTED, RplApplication::STATUS_ASSESSED], true)) {
            abort(403, 'Hanya pengajuan berstatus submitted atau assessed yang dapat diverifikasi.');
        }

        $this->applicationService->markStatus($application, RplApplication::STATUS_VERIFIED, [
            'verified_at' => now(),
            'verified_by' => $admin->id,
        ]);

        ActivityLog::record('verify_application', $application);
        Log::info('RPL application verified', ['application_id' => $application->id, 'verified_by' => $admin->id]);
    }

    public function publishApplication(RplApplication $application, User $admin): bool
    {
        if ($application->status !== RplApplication::STATUS_VERIFIED) {
            return false;
        }

        $assignedCount = $this->assignmentService->getAssessorCountForStudent($application->student_id);
        $submittedCount = $this->repository->getAssessmentsForApplication($application->id)
            ->whereNotNull('submitted_at')
            ->pluck('assessor_id')
            ->unique()
            ->count();

        if ($assignedCount === 0 || $submittedCount < $assignedCount) {
            return false;
        }

        $this->applicationService->markStatus($application, RplApplication::STATUS_PUBLISHED, [
            'published_at' => now(),
            'published_by' => $admin->id,
        ]);

        $application->loadMissing('student');
        $application->student?->notify(new \App\Modules\Assessment\Notifications\RplStatusNotification(
            'Hasil Nilai RPL Telah Diterbitkan',
            'Hasil penilaian RPL Anda telah resmi diverifikasi dan diterbitkan. Silakan periksa nilai akhir Anda di portal mahasiswa.',
            route('student.grades.index'),
            'Lihat Hasil Nilai'
        ));

        ActivityLog::record('publish_application', $application);
        Log::info('RPL application published', ['application_id' => $application->id, 'published_by' => $admin->id]);

        return true;
    }
}
