<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DisciplinaryAction extends Model
{
    public const TYPE_VERBAL_WARNING = 'verbal_warning';
    public const TYPE_WRITTEN_WARNING_1 = 'written_warning_1';
    public const TYPE_WRITTEN_WARNING_2 = 'written_warning_2';
    public const TYPE_WRITTEN_WARNING_3 = 'written_warning_3';
    public const TYPE_SUSPENSION = 'suspension';
    public const TYPE_DEMOTION_PENALTY = 'demotion_penalty';

    public const SEVERITY_MINOR = 'minor';
    public const SEVERITY_MODERATE = 'moderate';
    public const SEVERITY_SEVERE = 'severe';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_RESOLVED = 'resolved';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'employee_id',
        'action_type',
        'letter_number',
        'incident_date',
        'start_date',
        'end_date',
        'violation_category',
        'severity_level',
        'description',
        'penalty_details',
        'status',
        'follow_up_notes',
        'authorized_by_user_id',
        'created_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'incident_date' => 'date',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function authorizedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'authorized_by_user_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function getActionTypeLabelAttribute(): string
    {
        return match ($this->action_type) {
            self::TYPE_VERBAL_WARNING => 'Teguran Lisan',
            self::TYPE_WRITTEN_WARNING_1 => 'Surat Peringatan I (SP 1)',
            self::TYPE_WRITTEN_WARNING_2 => 'Surat Peringatan II (SP 2)',
            self::TYPE_WRITTEN_WARNING_3 => 'Surat Peringatan III (SP 3)',
            self::TYPE_SUSPENSION => 'Skorsing Sementara',
            self::TYPE_DEMOTION_PENALTY => 'Sanksi Demosi Jabatan',
            default => ucfirst(str_replace('_', ' ', $this->action_type)),
        };
    }

    public function getActionTypeBadgeAttribute(): string
    {
        return match ($this->action_type) {
            self::TYPE_VERBAL_WARNING => 'bg-info text-dark',
            self::TYPE_WRITTEN_WARNING_1 => 'bg-warning text-dark',
            self::TYPE_WRITTEN_WARNING_2 => 'bg-warning text-dark border border-dark',
            self::TYPE_WRITTEN_WARNING_3, self::TYPE_SUSPENSION, self::TYPE_DEMOTION_PENALTY => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    public function getSeverityLabelAttribute(): string
    {
        return match ($this->severity_level) {
            self::SEVERITY_MINOR => 'Ringan',
            self::SEVERITY_MODERATE => 'Sedang',
            self::SEVERITY_SEVERE => 'Berat',
            default => ucfirst($this->severity_level),
        };
    }

    public function getSeverityBadgeAttribute(): string
    {
        return match ($this->severity_level) {
            self::SEVERITY_MINOR => 'bg-secondary',
            self::SEVERITY_MODERATE => 'bg-warning text-dark',
            self::SEVERITY_SEVERE => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => 'Sanksi Aktif',
            self::STATUS_RESOLVED => 'Selesai / Terbina',
            self::STATUS_EXPIRED => 'Masa Berlaku Habis',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => 'bg-danger',
            self::STATUS_RESOLVED => 'bg-success',
            self::STATUS_EXPIRED => 'bg-secondary',
            self::STATUS_CANCELLED => 'bg-secondary-subtle text-dark border',
            default => 'bg-secondary',
        };
    }

    public function getIsActiveSanctionAttribute(): bool
    {
        if ($this->status !== self::STATUS_ACTIVE) {
            return false;
        }

        if ($this->end_date && $this->end_date->isPast()) {
            return false;
        }

        return true;
    }
}
