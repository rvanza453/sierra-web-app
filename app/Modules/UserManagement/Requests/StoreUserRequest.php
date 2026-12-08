<?php

namespace App\Modules\UserManagement\Requests;

use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(User::ROLE_ADMIN) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in([
                User::ROLE_ADMIN,
                User::ROLE_ADMIN_FAKULTAS,
                User::ROLE_ADMIN_PRODI,
                User::ROLE_ASSESSOR,
                User::ROLE_MAHASISWA,
            ])],
            'student_type' => ['nullable', 'required_if:role,mahasiswa', Rule::in([
                User::STUDENT_TYPE_EPORTO,
                User::STUDENT_TYPE_ALIH_KREDIT,
            ])],
            'nip_nim' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:30'],
            'faculty_id' => ['nullable', 'exists:faculties,id'],
            'study_program_id' => ['nullable', 'exists:study_programs,id'],
            'is_active' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active', true)]);
    }
}
