<?php

namespace App\Modules\Assessment\Models;

use App\Modules\Academic\Models\Course;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RplFinalGrade extends Model
{
    protected $fillable = [
        'rpl_application_id',
        'course_id',
        'final_score',
        'override_by',
    ];

    protected function casts(): array
    {
        return ['final_score' => 'float'];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
