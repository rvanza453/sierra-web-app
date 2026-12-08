<?php

namespace App\Modules\RplConfig\Requests;

use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRplConfigRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(User::ROLE_ADMIN) ?? false;
    }

    public function rules(): array
    {
        return [
            'max_upload_mb' => ['required', 'integer', 'min:1', 'max:50'],
            'allow_drive_link' => ['boolean'],
            'evidence_start_at' => ['nullable', 'date'],
            'evidence_end_at' => ['nullable', 'date', 'after:evidence_start_at'],
            'assessment_start_at' => ['nullable', 'date'],
            'assessment_end_at' => ['nullable', 'date', 'after:assessment_start_at'],
            'publish_reminder_at' => ['nullable', 'date'],
            'appeal_start_at' => ['nullable', 'date'],
            'appeal_end_at' => ['nullable', 'date', 'after:appeal_start_at'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'allow_drive_link' => $this->boolean('allow_drive_link'),
        ]);
    }
}
