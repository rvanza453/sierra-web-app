<?php

namespace App\Modules\Assessment\Requests;

use App\Modules\UserManagement\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class StoreGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(User::ROLE_ASSESSOR) ?? false;
    }

    public function rules(): array
    {
        if ($this->has('grades')) {
            return [
                'grades' => ['required', 'array'],
                'grades.*.course_id' => ['required', 'exists:courses,id'],
                'grades.*.score_v' => ['nullable', 'numeric', 'min:1', 'max:100'],
                'grades.*.score_a' => ['nullable', 'numeric', 'min:1', 'max:100'],
                'grades.*.score_t' => ['nullable', 'numeric', 'min:1', 'max:100'],
                'grades.*.score_m' => ['nullable', 'numeric', 'min:1', 'max:100'],
                'grades.*.final_score' => ['nullable', 'numeric', 'min:1', 'max:100'],
                'grades.*.assessor_comment' => ['nullable', 'string', 'max:2000'],
            ];
        }

        return [
            'course_id' => ['required', 'exists:courses,id'],
            'score_v' => ['nullable', 'required_without:final_score', 'numeric', 'min:1', 'max:100'],
            'score_a' => ['nullable', 'required_without:final_score', 'numeric', 'min:1', 'max:100'],
            'score_t' => ['nullable', 'required_without:final_score', 'numeric', 'min:1', 'max:100'],
            'score_m' => ['nullable', 'required_without:final_score', 'numeric', 'min:1', 'max:100'],
            'final_score' => ['nullable', 'required_without:score_v', 'numeric', 'min:1', 'max:100'],
            'assessor_comment' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
