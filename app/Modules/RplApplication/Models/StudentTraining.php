<?php

namespace App\Modules\RplApplication\Models;

use Illuminate\Database\Eloquent\Model;

class StudentTraining extends Model
{
    protected $table = 'student_trainings';
    protected $fillable = ['rpl_application_id', 'year', 'title', 'organizer', 'duration', 'attachment_path', 'attachment_link'];
}
