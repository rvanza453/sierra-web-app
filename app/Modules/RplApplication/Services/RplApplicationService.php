<?php

namespace App\Modules\RplApplication\Services;

use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\RplApplication\Models\RplEvidence;
use App\Modules\RplApplication\Repositories\RplApplicationRepository;
use App\Modules\RplConfig\Services\RplConfigService;
use App\Modules\UserManagement\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class RplApplicationService
{
    public function __construct(
        private readonly RplApplicationRepository $repository,
        private readonly RplConfigService $configService
    ) {}

    public function getOrCreateForStudent(User $student): RplApplication
    {
        return $this->repository->firstOrCreateForStudent($student->id, $student->name);
    }

    public function findById(int $id): ?RplApplication
    {
        return $this->repository->findById($id);
    }

    public function listForAssessorStudents(array $studentIds): Collection
    {
        return $this->repository->getByStudentIds($studentIds);
    }

    public function listAllSubmittedOrBeyond(): Collection
    {
        return $this->repository->getAllSubmittedOrBeyond();
    }

    public function saveProfile(User $student, array $data, ?UploadedFile $diplomaFile = null): RplApplication
    {
        $application = $this->getOrCreateForStudent($student);

        if ($diplomaFile) {
            $this->deleteStoredFile($application->diploma_path);
            $data['diploma_path'] = $diplomaFile->store('rpl/diplomas', 'local');
        }

        $application->update($data);

        return $application->fresh();
    }

    public function addEvidence(User $student, array $data, ?UploadedFile $file = null): RplEvidence
    {
        $application = $this->getOrCreateForStudent($student);

        if ($file) {
            $data['file_path'] = $file->store('rpl/evidences', 'local');
        }

        return $this->repository->addEvidence($application, $data);
    }

    public function deleteEvidence(RplEvidence $evidence): void
    {
        $this->deleteStoredFile($evidence->file_path);
        $this->repository->deleteEvidence($evidence);
    }

    public function setCourseSelection(User $student, int $courseId, bool $isApplying): void
    {
        $application = $this->getOrCreateForStudent($student);
        $application->courseSelections()->updateOrCreate(
            ['course_id' => $courseId],
            ['is_applying' => $isApplying]
        );
    }

    public function addHistoryItem(User $student, string $type, array $data, ?UploadedFile $file = null): void
    {
        $application = $this->getOrCreateForStudent($student);
        $relation = $this->resolveHistoryRelation($type);

        if ($file) {
            $data['attachment_path'] = $file->store('rpl/cv', 'local');
        }

        $application->{$relation}()->create($data);
    }

    public function deleteHistoryItem(User $student, string $type, int $id): void
    {
        $application = $this->getOrCreateForStudent($student);
        $relation = $this->resolveHistoryRelation($type);
        $item = $application->{$relation}()->where('id', $id)->first();
        if ($item) {
            $this->deleteStoredFile($item->attachment_path ?? null);
            $item->delete();
        }
    }

    private function deleteStoredFile(?string $path): void
    {
        if (! $path) {
            return;
        }
        Storage::disk('local')->delete($path);
        Storage::disk('public')->delete($path);
    }

    private function resolveHistoryRelation(string $type): string
    {
        return match ($type) {
            'educations' => 'educations',
            'trainings' => 'trainings',
            'seminars' => 'seminars',
            'awards' => 'awards',
            'organizations' => 'organizations',
            'work_experiences' => 'workExperiences',
            default => abort(404),
        };
    }

    public function submitManual(User $student): RplApplication
    {
        $application = $this->getOrCreateForStudent($student);
        if (! $application->isEditable()) {
            abort(403, 'Pengajuan RPL sudah dikunci dan tidak dapat dikirim ulang.');
        }

        $application->update([
            'status' => RplApplication::STATUS_SUBMITTED,
            'submitted_at' => now(),
            'is_auto_submitted' => false,
        ]);

        $student->notify(new \App\Modules\Assessment\Notifications\RplStatusNotification(
            'Pengajuan RPL Berhasil Dikumpulkan',
            'Pengajuan RPL Anda telah diterima oleh sistem dan menunggu proses penilaian oleh tim assessor.',
            route('student.rpl.index'),
            'Lihat Pengajuan Saya'
        ));

        Log::info('RPL application manually submitted', ['application_id' => $application->id, 'student_id' => $student->id]);

        return $application->fresh();
    }

    public function autoSubmitIfPastDeadline(): int
    {
        $config = $this->configService->getConfig();
        if (! $config->evidence_end_at || now()->lessThanOrEqualTo($config->evidence_end_at)) {
            return 0;
        }

        $count = $this->repository->submitDrafts();
        if ($count > 0) {
            Log::info('RPL applications auto-submitted after deadline', ['count' => $count]);
        }

        return $count;
    }

    public function markStatus(RplApplication $application, string $status, array $extra = []): void
    {
        $application->update(array_merge(['status' => $status], $extra));
    }
}
