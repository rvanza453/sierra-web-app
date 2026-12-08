<?php

namespace App\Modules\Assessment\Requests;

use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class SaveAssessorProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(User::ROLE_ASSESSOR) ?? false;
    }

    public function rules(): array
    {
        $hasPhoto = \App\Modules\Assessment\Models\AssessorProfile::where('user_id', $this->user()?->id)
            ->whereNotNull('photo_path')
            ->exists();

        return [
            'full_name_with_titles' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', 'max:20'],
            'rank_grade' => ['required', 'string', 'max:100'],
            'academic_position' => ['required', 'string', 'max:100'],
            'nip_nidn' => ['required', 'string', 'max:60'],
            'birth_place' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date'],
            'phone' => ['required', 'string', 'max:30'],
            'university_name' => ['required', 'string', 'max:255'],
            'university_address' => ['required', 'string', 'max:255'],
            'home_address' => ['required', 'string', 'max:255'],
            'office_phone_fax' => ['nullable', 'string', 'max:50'],
            'last_education_field' => ['required', 'string', 'max:255'],
            'association_name' => ['nullable', 'string', 'max:255'],
            'association_number' => ['nullable', 'string', 'max:100'],
            'photo' => [$hasPhoto ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png', 'max:3072'],
        ];
    }
}
