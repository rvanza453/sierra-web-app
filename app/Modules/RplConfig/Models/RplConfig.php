<?php

namespace App\Modules\RplConfig\Models;

use Illuminate\Database\Eloquent\Model;

class RplConfig extends Model
{
    protected $fillable = [
        'max_upload_mb',
        'allow_drive_link',
        'evidence_start_at',
        'evidence_end_at',
        'assessment_start_at',
        'assessment_end_at',
        'publish_reminder_at',
        'appeal_start_at',
        'appeal_end_at',
    ];

    protected function casts(): array
    {
        return [
            'max_upload_mb' => 'integer',
            'allow_drive_link' => 'boolean',
            'evidence_start_at' => 'datetime',
            'evidence_end_at' => 'datetime',
            'assessment_start_at' => 'datetime',
            'assessment_end_at' => 'datetime',
            'publish_reminder_at' => 'datetime',
            'appeal_start_at' => 'datetime',
            'appeal_end_at' => 'datetime',
        ];
    }

    public function isWithinEvidenceWindow(): bool
    {
        return $this->isWithinWindow($this->evidence_start_at, $this->evidence_end_at);
    }

    public function isWithinAssessmentWindow(): bool
    {
        return $this->isWithinWindow($this->assessment_start_at, $this->assessment_end_at);
    }

    public function isWithinAppealWindow(): bool
    {
        return $this->isWithinWindow($this->appeal_start_at, $this->appeal_end_at);
    }

    private function isWithinWindow($start, $end): bool
    {
        $now = now();
        if ($start && $now->lt($start)) {
            return false;
        }
        if ($end && $now->gt($end)) {
            return false;
        }

        return true;
    }
}
