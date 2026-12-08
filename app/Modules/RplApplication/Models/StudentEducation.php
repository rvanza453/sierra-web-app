<?php

namespace App\Modules\RplApplication\Models;

use Illuminate\Database\Eloquent\Model;

class StudentEducation extends Model
{
    protected $table = 'student_educations';
    protected $fillable = ['rpl_application_id', 'school_name', 'graduation_year', 'major', 'attachment_path', 'attachment_link'];
}
