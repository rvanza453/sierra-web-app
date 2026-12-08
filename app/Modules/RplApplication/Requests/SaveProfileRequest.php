<?php

namespace App\Modules\RplApplication\Requests;

use App\Modules\RplConfig\Services\RplConfigService;
use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class SaveProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(User::ROLE_MAHASISWA) ?? false;
    }

    public function rules(RplConfigService $configService): array
    {
        $config = $configService->getConfig();
        $maxKb = $config->max_upload_mb * 1024;

        return [
            'full_name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:30'],
            'birth_place' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:20'],
            'marital_status' => ['nullable', 'string', 'max:30'],
            'religion' => ['nullable', 'string', 'max:30'],
            'nationality' => ['nullable', 'string', 'max:60'],
            'address' => ['required', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:15'],
            'phone_home' => ['nullable', 'string', 'max:30'],
            'phone_office' => ['nullable', 'string', 'max:30'],
            'phone_mobile' => ['nullable', 'string', 'max:30'],
            'last_education' => ['required', 'string', 'max:100'],
            'previous_university' => ['nullable', 'string', 'max:255'],
            'previous_study_program' => ['nullable', 'string', 'max:255'],
            'graduation_year' => ['nullable', 'string', 'max:10'],
            'work_institution' => ['nullable', 'string', 'max:255'],
            'work_position' => ['nullable', 'string', 'max:255'],
            'employment_status' => ['nullable', 'string', 'max:40'],
            'employment_status_other' => ['nullable', 'string', 'max:100'],
            'work_address' => ['nullable', 'string', 'max:255'],
            'work_phone' => ['nullable', 'string', 'max:30'],
            'supervisor_name' => ['nullable', 'string', 'max:255'],
            'supervisor_position' => ['nullable', 'string', 'max:255'],
            'diploma_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', "max:{$maxKb}"],
            'diploma_drive_link' => $config->allow_drive_link ? ['nullable', 'url', 'max:500'] : ['prohibited'],
        ];
    }
}
