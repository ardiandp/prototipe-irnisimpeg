<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerformanceIndicator extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'category',
        'department_id',
        'measurement_unit',
        'target_value',
        'default_weight',
        'description',
        'is_active',
    ];

    protected $casts = [
        'default_weight' => 'integer',
        'is_active' => 'boolean',
    ];

    public const CATEGORIES = [
        'core' => 'Kompetensi Inti Perusahaan',
        'functional' => 'Teknis / Fungsional Departemen',
        'behavioral' => 'Perilaku Kerja & Integritas',
    ];

    public const UNITS = [
        'percentage' => 'Persentase (%)',
        'numeric' => 'Angka Numerik',
        'rating_scale' => 'Skala Nilai 1 - 5',
        'currency' => 'Nilai Finansial (IDR)',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function periodIndicators(): HasMany
    {
        return $this->hasMany(PerformancePeriodIndicator::class);
    }

    public function periods(): BelongsToMany
    {
        return $this->belongsToMany(PerformancePeriod::class, 'performance_period_indicators')
            ->withPivot(['id', 'weight_percentage', 'target_value'])
            ->withTimestamps();
    }
}
