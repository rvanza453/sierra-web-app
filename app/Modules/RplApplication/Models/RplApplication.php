<?php

namespace App\Modules\RplApplication\Models;

use App\Modules\Assessment\Models\RplAssessment;
use App\Modules\Assessment\Models\RplFinalGrade;
use App\Modules\UserManagement\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RplApplication extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_ASSESSED = 'assessed';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'student_id',
        'full_name',
        'nik',
        'birth_place',
        'birth_date',
        'gender',
        'marital_status',
        'religion',
        'nationality',
        'address',
        'postal_code',
        'phone_home',
        'phone_office',
        'phone_mobile',
        'last_education',
        'previous_university',
        'previous_study_program',
        'graduation_year',
        'work_institution',
        'work_position',
        'employment_status',
        'employment_status_other',
        'work_address',
        'work_phone',
        'supervisor_name',
        'supervisor_position',
        'diploma_path',
        'diploma_drive_link',
        'status',
        'submitted_at',
        'is_auto_submitted',
        'verified_at',
        'verified_by',
        'published_at',
        'published_by',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'submitted_at' => 'datetime',
            'is_auto_submitted' => 'boolean',
            'verified_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function evidences(): HasMany
    {
        return $this->hasMany(RplEvidence::class);
    }

    public function courseSelections(): HasMany
    {
        return $this->hasMany(RplApplicationCourse::class);
    }

    public function educations(): HasMany
    {
        return $this->hasMany(StudentEducation::class);
    }

    public function trainings(): HasMany
    {
        return $this->hasMany(StudentTraining::class);
    }

    public function seminars(): HasMany
    {
        return $this->hasMany(StudentSeminar::class);
    }

    public function awards(): HasMany
    {
        return $this->hasMany(StudentAward::class);
    }

    public function organizations(): HasMany
    {
        return $this->hasMany(StudentOrganization::class);
    }

    public function workExperiences(): HasMany
    {
        return $this->hasMany(StudentWorkExperience::class);
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(RplAssessment::class);
    }

    public function finalGrades(): HasMany
    {
        return $this->hasMany(RplFinalGrade::class);
    }

    public function isEditable(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }
}
