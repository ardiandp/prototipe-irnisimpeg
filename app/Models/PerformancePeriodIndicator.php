<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformancePeriodIndicator extends Model
{
    use HasFactory;

    protected $fillable = [
        'performance_period_id',
        'performance_indicator_id',
        'weight_percentage',
        'target_value',
    ];

    protected $casts = [
        'weight_percentage' => 'integer',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(PerformancePeriod::class, 'performance_period_id');
    }

    public function indicator(): BelongsTo
    {
        return $this->belongsTo(PerformanceIndicator::class, 'performance_indicator_id');
    }
}
