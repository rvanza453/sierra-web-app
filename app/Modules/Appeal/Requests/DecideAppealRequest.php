<?php

namespace App\Modules\Appeal\Requests;

use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DecideAppealRequest extends FormRequest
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
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
            'new_score' => ['required_if:decision,approved', 'nullable', 'numeric', 'min:1', 'max:100'],
            'review_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
