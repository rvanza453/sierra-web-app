<?php

namespace App\Modules\Appeal\Requests;

use App\Modules\RplConfig\Services\RplConfigService;
use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class StoreAppealRequest extends FormRequest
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
            'course_id' => ['required', 'exists:courses,id'],
            'reason' => ['required', 'string', 'max:2000'],
            'appeal_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', "max:{$maxKb}"],
            'drive_link' => $config->allow_drive_link ? ['nullable', 'url', 'max:500'] : ['prohibited'],
        ];
    }
}
