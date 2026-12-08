<?php

namespace App\Modules\RplApplication\Models;

use App\Modules\Academic\Models\Course;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RplEvidence extends Model
{
    protected $table = 'rpl_evidences';

    protected $fillable = [
        'rpl_application_id',
        'course_id',
        'title',
        'document_type',
        'file_path',
        'drive_link',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(RplApplication::class, 'rpl_application_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
