<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerformancePeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'period_type',
        'year',
        'start_date',
        'end_date',
        'appraisal_due_date',
        'status',
        'description',
        'created_by_user_id',
    ];

    protected $casts = [
        'year' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'appraisal_due_date' => 'date',
    ];

    public const STATUS_DRAFT = 'draft';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_CLOSED = 'closed';

    public const STATUSES = [
        self::STATUS_DRAFT => 'Draft / Perencanaan',
        self::STATUS_ACTIVE => 'Aktif / Berjalan',
        self::STATUS_CLOSED => 'Ditutup / Selesai',
    ];

    public const PERIOD_TYPES = [
        'annual' => 'Tahunan',
        'semester' => 'Semesteran',
        'quarterly' => 'Triwulanan',
    ];

    public function appraisals(): HasMany
    {
        return $this->hasMany(PerformanceAppraisal::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function periodIndicators(): HasMany
    {
        return $this->hasMany(PerformancePeriodIndicator::class);
    }

    public function indicators(): BelongsToMany
    {
        return $this->belongsToMany(PerformanceIndicator::class, 'performance_period_indicators')
            ->withPivot(['id', 'weight_percentage', 'target_value'])
            ->withTimestamps();
    }
}
