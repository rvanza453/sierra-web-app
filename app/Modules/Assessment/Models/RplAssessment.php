<?php

namespace App\Modules\Assessment\Models;

use App\Modules\Academic\Models\Course;
use App\Modules\UserManagement\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RplAssessment extends Model
{
    protected $fillable = [
        'rpl_application_id',
        'course_id',
        'assessor_id',
        'score_v',
        'score_a',
        'score_t',
        'score_m',
        'final_score',
        'assessor_comment',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'score_v' => 'float',
            'score_a' => 'float',
            'score_t' => 'float',
            'score_m' => 'float',
            'final_score' => 'float',
            'submitted_at' => 'datetime',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function assessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessor_id');
    }
}
