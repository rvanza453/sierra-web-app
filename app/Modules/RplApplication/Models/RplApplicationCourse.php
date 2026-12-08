<?php

namespace App\Modules\RplApplication\Models;

use App\Modules\Academic\Models\Course;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RplApplicationCourse extends Model
{
    protected $fillable = ['rpl_application_id', 'course_id', 'is_applying'];

    protected function casts(): array
    {
        return ['is_applying' => 'boolean'];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
