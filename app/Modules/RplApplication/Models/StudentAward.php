<?php

namespace App\Modules\RplApplication\Models;

use Illuminate\Database\Eloquent\Model;

class StudentAward extends Model
{
    protected $table = 'student_awards';
    protected $fillable = ['rpl_application_id', 'year', 'title', 'issuer', 'attachment_path', 'attachment_link'];
}
