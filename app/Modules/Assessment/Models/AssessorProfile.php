<?php

namespace App\Modules\Assessment\Models;

use App\Modules\UserManagement\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'full_name_with_titles',
        'gender',
        'rank_grade',
        'academic_position',
        'nip_nidn',
        'birth_place',
        'birth_date',
        'phone',
        'university_name',
        'university_address',
        'home_address',
        'office_phone_fax',
        'last_education_field',
        'association_name',
        'association_number',
        'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
