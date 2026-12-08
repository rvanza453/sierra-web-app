<?php

namespace App\Modules\RplApplication\Models;

use Illuminate\Database\Eloquent\Model;

class StudentSeminar extends Model
{
    protected $table = 'student_seminars';
    protected $fillable = ['rpl_application_id', 'year', 'title', 'organizer', 'role_status', 'attachment_path', 'attachment_link'];
}
