<?php

namespace App\Modules\AssessorAssignment\Requests;

use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SyncAssessorAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(
            User::ROLE_ADMIN,
            User::ROLE_ADMIN_FAKULTAS,
            User::ROLE_ADMIN_PRODI
        ) ?? false;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', Rule::exists('users', 'id')->where('role', User::ROLE_MAHASISWA)],
            'assessor_ids' => ['required', 'array', 'min:1'],
            'assessor_ids.*' => [Rule::exists('users', 'id')->where('role', User::ROLE_ASSESSOR)],
        ];
    }
}
