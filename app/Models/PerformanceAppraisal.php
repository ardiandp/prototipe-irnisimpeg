<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerformanceAppraisal extends Model
{
    use HasFactory;

    protected $fillable = [
        'performance_period_id',
        'employee_id',
        'evaluator_employee_id',
        'status',
        'self_rating',
        'manager_rating',
        'final_score',
        'final_grade',
        'self_summary',
        'manager_summary',
        'strengths',
        'improvements',
        'self_submitted_at',
        'manager_submitted_at',
        'completed_at',
    ];

    protected $casts = [
        'self_rating' => 'float',
        'manager_rating' => 'float',
        'final_score' => 'float',
        'self_submitted_at' => 'datetime',
        'manager_submitted_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SELF_REVIEW = 'self_review';
    public const STATUS_MANAGER_REVIEW = 'manager_review';
    public const STATUS_COMPLETED = 'completed';

    public const STATUSES = [
        self::STATUS_DRAFT => 'Draft / Belum Diisi',
        self::STATUS_SELF_REVIEW => 'Self Assessment Selesai',
        self::STATUS_MANAGER_REVIEW => 'Penilaian Atasan Selesai',
        self::STATUS_COMPLETED => 'Final / Selesai',
    ];

    public const GRADES = [
        'A' => ['label' => 'Sangat Baik (A)', 'badge' => 'success', 'desc' => 'Melampaui Target (Exceeds Expectations)'],
        'B' => ['label' => 'Baik (B)', 'badge' => 'primary', 'desc' => 'Memenuhi Target (Meets Expectations)'],
        'C' => ['label' => 'Cukup (C)', 'badge' => 'warning', 'desc' => 'Perlu Peningkatan (Needs Improvement)'],
        'D' => ['label' => 'Kurang (D)', 'badge' => 'danger', 'desc' => 'Di Bawah Standar (Unsatisfactory)'],
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(PerformancePeriod::class, 'performance_period_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'evaluator_employee_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PerformanceAppraisalItem::class);
    }

    /**
     * Menghitung total skor tertimbang (skala 0 - 100) dan menentukan grade.
     */
    public function recalculateScores(): void
    {
        $items = $this->items()->get();
        if ($items->isEmpty()) {
            return;
        }

        $totalSelfWeighted = 0;
        $totalManagerWeighted = 0;
        $totalWeight = 0;

        foreach ($items as $item) {
            $w = $item->weight_percentage > 0 ? $item->weight_percentage : 20;
            $totalWeight += $w;

            if ($item->self_score !== null) {
                // self_score skala 1-5, dinormalisasi ke skala 100 (score / 5 * 100)
                $normalizedSelf = ($item->self_score / 5.0) * 100;
                $totalSelfWeighted += ($normalizedSelf * $w);
            }

            if ($item->manager_score !== null) {
                $normalizedManager = ($item->manager_score / 5.0) * 100;
                $weightedScore = ($normalizedManager * $w) / 100.0;
                $item->update(['weighted_score' => round($weightedScore, 2)]);
                $totalManagerWeighted += ($normalizedManager * $w);
            }
        }

        $divisor = $totalWeight > 0 ? $totalWeight : 100;

        $avgSelf = $totalSelfWeighted > 0 ? round($totalSelfWeighted / $divisor, 2) : null;
        $finalScore = $totalManagerWeighted > 0 ? round($totalManagerWeighted / $divisor, 2) : null;

        $grade = null;
        if ($finalScore !== null) {
            if ($finalScore >= 85) {
                $grade = 'A';
            } elseif ($finalScore >= 70) {
                $grade = 'B';
            } elseif ($finalScore >= 55) {
                $grade = 'C';
            } else {
                $grade = 'D';
            }
        }

        $this->update([
            'self_rating' => $avgSelf ? round($avgSelf / 20.0, 2) : null, // konversi kembali ke skala 1-5
            'manager_rating' => $finalScore ? round($finalScore / 20.0, 2) : null,
            'final_score' => $finalScore,
            'final_grade' => $grade,
        ]);
    }
}
