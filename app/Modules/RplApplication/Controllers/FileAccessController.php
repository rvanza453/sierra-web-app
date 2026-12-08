<?php

namespace App\Modules\RplApplication\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Appeal\Models\RplAppeal;
use App\Modules\AssessorAssignment\Models\AssessorStudentAssignment;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\RplApplication\Models\RplEvidence;
use App\Modules\RplApplication\Models\StudentAward;
use App\Modules\RplApplication\Models\StudentEducation;
use App\Modules\RplApplication\Models\StudentOrganization;
use App\Modules\RplApplication\Models\StudentSeminar;
use App\Modules\RplApplication\Models\StudentTraining;
use App\Modules\RplApplication\Models\StudentWorkExperience;
use App\Modules\UserManagement\Models\User;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FileAccessController extends Controller
{
    public function show(string $type, int $id): BinaryFileResponse
    {
        [$application, $path] = $this->resolveApplicationAndPath($type, $id);

        if (! $application || ! $path) {
            abort(404);
        }

        $this->authorizeAccess($application);

        if (Storage::disk('local')->exists($path)) {
            return response()->file(Storage::disk('local')->path($path));
        }

        if (Storage::disk('public')->exists($path)) {
            return response()->file(Storage::disk('public')->path($path));
        }

        abort(404);
    }

    private function resolveApplicationAndPath(string $type, int $id): array
    {
        return match ($type) {
            'diploma' => (function () use ($id) {
                $app = RplApplication::with('student')->find($id);
                return [$app, $app?->diploma_path];
            })(),
            'evidence' => (function () use ($id) {
                $ev = RplEvidence::with('application.student')->find($id);
                return [$ev?->application, $ev?->file_path];
            })(),
            'appeal' => (function () use ($id) {
                $appeal = RplAppeal::with('application.student')->find($id);
                return [$appeal?->application, $appeal?->file_path];
            })(),
            'educations' => $this->resolveCv(StudentEducation::class, $id),
            'trainings' => $this->resolveCv(StudentTraining::class, $id),
            'seminars' => $this->resolveCv(StudentSeminar::class, $id),
            'awards' => $this->resolveCv(StudentAward::class, $id),
            'organizations' => $this->resolveCv(StudentOrganization::class, $id),
            'work_experiences' => $this->resolveCv(StudentWorkExperience::class, $id),
            default => [null, null],
        };
    }

    private function resolveCv(string $modelClass, int $id): array
    {
        $item = $modelClass::find($id);
        if (! $item) {
            return [null, null];
        }
        $app = RplApplication::with('student')->find($item->rpl_application_id);

        return [$app, $item->attachment_path];
    }

    private function authorizeAccess(RplApplication $application): void
    {
        $actor = auth()->user();

        if ($actor->hasRole(User::ROLE_MAHASISWA)) {
            if ($application->student_id !== $actor->id) {
                abort(403);
            }
            return;
        }

        if ($actor->hasRole(User::ROLE_ASSESSOR)) {
            $assigned = AssessorStudentAssignment::where('assessor_id', $actor->id)
                ->where('student_id', $application->student_id)
                ->exists();
            if (! $assigned) {
                abort(403);
            }
            return;
        }

        if ($actor->hasRole(User::ROLE_ADMIN, User::ROLE_ADMIN_FAKULTAS, User::ROLE_ADMIN_PRODI)) {
            if (! $actor->canAccessUnit($application->student)) {
                abort(403);
            }
            return;
        }

        abort(403);
    }
}
