<?php

namespace App\Modules\RplApplication\Models;

use Illuminate\Database\Eloquent\Model;

class StudentOrganization extends Model
{
    protected $table = 'student_organizations';
    protected $fillable = ['rpl_application_id', 'year', 'name', 'position', 'attachment_path', 'attachment_link'];
}
