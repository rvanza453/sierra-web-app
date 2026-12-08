<?php

namespace App\Modules\Academic\Requests;

use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCpmkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(User::ROLE_ADMIN) ?? false;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'exists:courses,id'],
            'code' => ['required', 'string', 'max:30'],
            'description' => ['required', 'string'],
        ];
    }
}
