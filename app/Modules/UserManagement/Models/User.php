<?php

namespace App\Modules\UserManagement\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_ADMIN_FAKULTAS = 'admin_fakultas';
    public const ROLE_ADMIN_PRODI = 'admin_prodi';
    public const ROLE_ASSESSOR = 'assessor';
    public const ROLE_MAHASISWA = 'mahasiswa';

    public const STUDENT_TYPE_EPORTO = 'eporto';
    public const STUDENT_TYPE_ALIH_KREDIT = 'alih_kredit';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'student_type',
        'nip_nim',
        'phone',
        'is_active',
        'faculty_id',
        'study_program_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }

    public function faculty(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Modules\Academic\Models\Faculty::class);
    }

    public function studyProgram(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Modules\Academic\Models\StudyProgram::class);
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function canAccessUnit(?self $target): bool
    {
        if ($this->hasRole(self::ROLE_ADMIN)) {
            return true;
        }

        if (! $target) {
            return false;
        }

        if ($this->hasRole(self::ROLE_ADMIN_FAKULTAS) && $this->faculty_id !== null) {
            return $this->faculty_id === $target->faculty_id;
        }

        if ($this->hasRole(self::ROLE_ADMIN_PRODI) && $this->study_program_id !== null) {
            return $this->study_program_id === $target->study_program_id;
        }

        return $this->hasRole(self::ROLE_ADMIN_FAKULTAS, self::ROLE_ADMIN_PRODI);
    }
}
