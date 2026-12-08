<?php

namespace App\Modules\Appeal\Services;

use App\Modules\Appeal\Models\RplAppeal;
use App\Modules\Appeal\Repositories\AppealRepository;
use App\Modules\Assessment\Services\AssessmentService;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\RplApplication\Services\RplApplicationService;
use App\Modules\UserManagement\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class AppealService
{
    public function __construct(
        private readonly AppealRepository $repository,
        private readonly RplApplicationService $applicationService,
        private readonly AssessmentService $assessmentService
    ) {}

    public function listForStudent(int $studentId): Collection
    {
        return $this->repository->listForStudent($studentId);
    }

    public function listAll(): Collection
    {
        return $this->repository->listAll();
    }

    public function submitAppeal(User $student, array $data, ?UploadedFile $file = null): RplAppeal
    {
        $application = $this->applicationService->getOrCreateForStudent($student);
        if ($application->status !== RplApplication::STATUS_PUBLISHED) {
            abort(403, 'Banding hanya dapat diajukan setelah nilai resmi di-publish.');
        }

        $hasPending = RplAppeal::where('rpl_application_id', $application->id)
            ->where('course_id', $data['course_id'])
            ->where('status', RplAppeal::STATUS_PENDING)
            ->exists();
        if ($hasPending) {
            abort(403, 'Sudah terdapat pengajuan banding yang masih diproses untuk mata kuliah ini.');
        }

        if ($file) {
            $data['file_path'] = $file->store('rpl/appeals', 'local');
        }

        return $this->repository->create([
            'rpl_application_id' => $application->id,
            'course_id' => $data['course_id'],
            'student_id' => $student->id,
            'reason' => $data['reason'],
            'file_path' => $data['file_path'] ?? null,
            'drive_link' => $data['drive_link'] ?? null,
            'status' => RplAppeal::STATUS_PENDING,
        ]);
    }

    public function decide(RplAppeal $appeal, User $admin, array $data): RplAppeal
    {
        if ($appeal->status !== RplAppeal::STATUS_PENDING) {
            abort(403, 'Pengajuan banding ini sudah diputuskan sebelumnya.');
        }

        $decision = $data['decision'];

        $appeal->update([
            'status' => $decision,
            'new_score' => $decision === RplAppeal::STATUS_APPROVED ? $data['new_score'] : null,
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
            'review_note' => $data['review_note'] ?? null,
        ]);

        if ($decision === RplAppeal::STATUS_APPROVED && isset($data['new_score'])) {
            $this->assessmentService->overrideFinalGrade(
                $appeal->rpl_application_id,
                $appeal->course_id,
                (float) $data['new_score'],
                $admin->id
            );
        }

        $appeal->loadMissing('student', 'course');
        $statusLabel = $decision === RplAppeal::STATUS_APPROVED ? 'disetujui' : 'ditolak';
        $appeal->student?->notify(new \App\Modules\Assessment\Notifications\RplStatusNotification(
            'Keputusan Pengajuan Banding RPL',
            "Pengajuan banding Anda untuk mata kuliah {$appeal->course?->name} telah {$statusLabel}.",
            route('student.appeals.index'),
            'Lihat Status Banding'
        ));

        \App\Modules\UserManagement\Models\ActivityLog::record('decide_appeal', $appeal, [
            'decision' => $decision,
            'new_score' => $data['new_score'] ?? null,
        ]);

        Log::info('Appeal decided', [
            'appeal_id' => $appeal->id,
            'decision' => $decision,
            'reviewed_by' => $admin->id,
        ]);

        return $appeal->fresh();
    }
}
