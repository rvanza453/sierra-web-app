<?php

namespace App\Modules\RplApplication\Models;

use Illuminate\Database\Eloquent\Model;

class StudentWorkExperience extends Model
{
    protected $table = 'student_work_experiences';
    protected $fillable = ['rpl_application_id', 'institution', 'period', 'position', 'main_duties', 'attachment_path', 'attachment_link'];
}
