<?php

namespace App\Modules\UserManagement\Requests;

use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage', User::class) ?? false;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'role' => ['required', Rule::in([
                User::ROLE_ADMIN,
                User::ROLE_ADMIN_FAKULTAS,
                User::ROLE_ADMIN_PRODI,
                User::ROLE_ASSESSOR,
                User::ROLE_MAHASISWA,
            ])],
            'student_type' => ['nullable', Rule::in([User::STUDENT_TYPE_EPORTO, User::STUDENT_TYPE_ALIH_KREDIT])],
            'nip_nim' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:30'],
            'faculty_id' => ['nullable', 'exists:faculties,id'],
            'study_program_id' => ['nullable', 'exists:study_programs,id'],
        ];
    }
}
