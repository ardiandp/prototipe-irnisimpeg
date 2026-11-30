<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareerTransition extends Model
{
    public const TYPE_PROMOTION = 'promotion';
    public const TYPE_MUTATION = 'mutation';
    public const TYPE_DEMOTION = 'demotion';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'employee_id',
        'transition_type',
        'letter_number',
        'effective_date',
        'old_branch_id',
        'old_department_id',
        'old_position_id',
        'old_job_grade_id',
        'old_manager_id',
        'new_branch_id',
        'new_department_id',
        'new_position_id',
        'new_job_grade_id',
        'new_manager_id',
        'reason',
        'notes',
        'status',
        'created_by_user_id',
        'approved_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'effective_date' => 'date',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function oldBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'old_branch_id');
    }

    public function newBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'new_branch_id');
    }

    public function oldDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'old_department_id');
    }

    public function newDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'new_department_id');
    }

    public function oldPosition(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'old_position_id');
    }

    public function newPosition(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'new_position_id');
    }

    public function oldJobGrade(): BelongsTo
    {
        return $this->belongsTo(JobGrade::class, 'old_job_grade_id');
    }

    public function newJobGrade(): BelongsTo
    {
        return $this->belongsTo(JobGrade::class, 'new_job_grade_id');
    }

    public function oldManager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'old_manager_id');
    }

    public function newManager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'new_manager_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->transition_type) {
            self::TYPE_PROMOTION => 'Promosi',
            self::TYPE_MUTATION => 'Mutasi',
            self::TYPE_DEMOTION => 'Demosi',
            default => ucfirst($this->transition_type),
        };
    }

    public function getTypeBadgeAttribute(): string
    {
        return match ($this->transition_type) {
            self::TYPE_PROMOTION => 'bg-success',
            self::TYPE_MUTATION => 'bg-info text-dark',
            self::TYPE_DEMOTION => 'bg-warning text-dark',
            default => 'bg-secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'Disetujui / Efektif',
            self::STATUS_PENDING => 'Menunggu Keputusan',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'bg-success',
            self::STATUS_PENDING => 'bg-warning text-dark',
            self::STATUS_CANCELLED => 'bg-secondary',
            default => 'bg-secondary',
        };
    }
}
