<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetAssignment extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_RETURNED = 'returned';
    public const STATUS_LOST = 'lost';

    protected $fillable = [
        'asset_id',
        'employee_id',
        'handover_number',
        'assigned_date',
        'condition_on_assignment',
        'assignment_notes',
        'assigned_by_user_id',
        'returned_date',
        'return_number',
        'condition_on_return',
        'return_notes',
        'received_by_user_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'assigned_date' => 'date',
            'returned_date' => 'date',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by_user_id');
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by_user_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => 'Sedang Dipinjamkan',
            self::STATUS_RETURNED => 'Sudah Dikembalikan',
            self::STATUS_LOST => 'Aset Hilang',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => 'bg-primary',
            self::STATUS_RETURNED => 'bg-success',
            self::STATUS_LOST => 'bg-danger',
            default => 'bg-secondary',
        };
    }
}
