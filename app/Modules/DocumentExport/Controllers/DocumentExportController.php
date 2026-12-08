<?php

namespace App\Modules\DocumentExport\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Assessment\Models\AssessorProfile;
use App\Modules\DocumentExport\Services\DocumentExportService;
use App\Modules\RplApplication\Models\RplApplication;
use App\Modules\UserManagement\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentExportController extends Controller
{
    public function __construct(
        private readonly DocumentExportService $exportService
    ) {}

    public function download(Request $request, RplApplication $application, string $type): BinaryFileResponse
    {
        $application->loadMissing('student');
        $this->authorizeUnitAccess($application->student);
        $format = $request->query('format') === 'pdf' ? 'pdf' : 'docx';

        $path = match ($type) {
            'f02' => $this->exportService->generateF02($application, $format),
            'f03' => $this->exportService->generateF03($application, true, $format),
            'f07' => $this->exportService->generateF07($application, $request->query('format') === 'docx' ? 'docx' : 'pdf'),
            'bundle-zip' => $this->exportService->generateBundleZip($application, $format),
            default => abort(404),
        };

        return response()->download($path)->deleteFileAfterSend(true);
    }

    public function downloadAssessorF04(Request $request, AssessorProfile $profile): BinaryFileResponse
    {
        $user = auth()->user();
        $profile->loadMissing('user');
        $isOwnerAssessor = $user->hasRole(User::ROLE_ASSESSOR) && $profile->user_id === $user->id;

        if (! $isOwnerAssessor) {
            $this->authorizeUnitAccess($profile->user);
        }

        $format = $request->query('format') === 'pdf' ? 'pdf' : 'docx';
        $path = $this->exportService->generateF04($profile, $format);

        return response()->download($path)->deleteFileAfterSend(true);
    }

    private function authorizeUnitAccess(?User $targetUser): void
    {
        $actor = auth()->user();
        if (! $actor->hasRole(User::ROLE_ADMIN, User::ROLE_ADMIN_FAKULTAS, User::ROLE_ADMIN_PRODI)) {
            abort(403);
        }

        if ($actor->hasRole(User::ROLE_ADMIN)) {
            return;
        }

        if (! $targetUser) {
            abort(403);
        }

        if ($actor->hasRole(User::ROLE_ADMIN_FAKULTAS) && $targetUser->faculty_id !== $actor->faculty_id) {
            abort(403);
        }

        if ($actor->hasRole(User::ROLE_ADMIN_PRODI) && $targetUser->study_program_id !== $actor->study_program_id) {
            abort(403);
        }
    }
}
