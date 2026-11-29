<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformanceAppraisalItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'performance_appraisal_id',
        'performance_indicator_id',
        'weight_percentage',
        'target_value',
        'actual_value',
        'self_score',
        'self_notes',
        'manager_score',
        'manager_notes',
        'weighted_score',
    ];

    protected $casts = [
        'weight_percentage' => 'integer',
        'self_score' => 'float',
        'manager_score' => 'float',
        'weighted_score' => 'float',
    ];

    public function appraisal(): BelongsTo
    {
        return $this->belongsTo(PerformanceAppraisal::class, 'performance_appraisal_id');
    }

    public function indicator(): BelongsTo
    {
        return $this->belongsTo(PerformanceIndicator::class, 'performance_indicator_id');
    }
}
