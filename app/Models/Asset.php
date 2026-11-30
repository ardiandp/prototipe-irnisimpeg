<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asset extends Model
{
    public const STATUS_AVAILABLE = 'available';
    public const STATUS_ASSIGNED = 'assigned';
    public const STATUS_MAINTENANCE = 'maintenance';
    public const STATUS_DISPOSED = 'disposed';
    public const STATUS_LOST = 'lost';

    public const CONDITION_GOOD = 'good';
    public const CONDITION_FAIR = 'fair';
    public const CONDITION_DAMAGED = 'damaged';
    public const CONDITION_UNDER_REPAIR = 'under_repair';
    public const CONDITION_DISPOSED = 'disposed';

    protected $fillable = [
        'asset_code',
        'name',
        'asset_category_id',
        'company_id',
        'branch_id',
        'brand',
        'model_type',
        'serial_number',
        'purchase_date',
        'purchase_cost',
        'condition',
        'status',
        'current_employee_id',
        'specifications',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'purchase_cost' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class, 'asset_category_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function currentEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'current_employee_id');
    }

    public function assignments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AssetAssignment::class)->orderByDesc('assigned_date')->orderByDesc('id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_AVAILABLE => 'Tersedia di Gudang',
            self::STATUS_ASSIGNED => 'Digunakan Pegawai',
            self::STATUS_MAINTENANCE => 'Dalam Perbaikan/Servis',
            self::STATUS_DISPOSED => 'Dihapus/Afkir',
            self::STATUS_LOST => 'Hilang',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_AVAILABLE => 'bg-success',
            self::STATUS_ASSIGNED => 'bg-primary',
            self::STATUS_MAINTENANCE => 'bg-warning text-dark',
            self::STATUS_DISPOSED => 'bg-secondary',
            self::STATUS_LOST => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    public function getConditionLabelAttribute(): string
    {
        return match ($this->condition) {
            self::CONDITION_GOOD => 'Baik / Prima',
            self::CONDITION_FAIR => 'Cukup / Berfungsi',
            self::CONDITION_DAMAGED => 'Rusak Ringan',
            self::CONDITION_UNDER_REPAIR => 'Sedang Diperbaiki',
            self::CONDITION_DISPOSED => 'Rusak Total / Afkir',
            default => ucfirst($this->condition),
        };
    }

    public function getConditionBadgeAttribute(): string
    {
        return match ($this->condition) {
            self::CONDITION_GOOD => 'text-bg-success',
            self::CONDITION_FAIR => 'text-bg-info text-dark',
            self::CONDITION_DAMAGED => 'text-bg-warning text-dark',
            self::CONDITION_UNDER_REPAIR => 'text-bg-secondary',
            self::CONDITION_DISPOSED => 'text-bg-danger',
            default => 'text-bg-secondary',
        };
    }
}
