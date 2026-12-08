<?php

namespace App\Modules\RplApplication\Requests;

use App\Modules\RplConfig\Services\RplConfigService;
use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEvidenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(User::ROLE_MAHASISWA) ?? false;
    }

    public function rules(RplConfigService $configService): array
    {
        $config = $configService->getConfig();
        $maxKb = $config->max_upload_mb * 1024;

        $fileRules = $config->allow_drive_link
            ? ['nullable', 'required_without:drive_link', 'file', 'mimes:pdf,jpg,jpeg,png', "max:{$maxKb}"]
            : ['required', 'file', 'mimes:pdf,jpg,jpeg,png', "max:{$maxKb}"];

        $linkRules = $config->allow_drive_link
            ? ['nullable', 'required_without:evidence_file', 'url', 'max:500']
            : ['prohibited'];

        $student = $this->user();

        return [
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')->where(function ($query) use ($student) {
                    $query->where('is_active', true);
                    if ($student?->study_program_id !== null) {
                        $query->where('study_program_id', $student->study_program_id);
                    }
                }),
            ],
            'title' => ['required', 'string', 'max:255'],
            'document_type' => ['nullable', 'string', 'max:60'],
            'evidence_file' => $fileRules,
            'drive_link' => $linkRules,
        ];
    }

    public function messages(): array
    {
        return [
            'evidence_file.required_without' => 'Wajib melampirkan file bukti atau mengisi link Google Drive.',
            'drive_link.required_without' => 'Wajib mengisi link Google Drive atau mengunggah file bukti.',
        ];
    }
}
