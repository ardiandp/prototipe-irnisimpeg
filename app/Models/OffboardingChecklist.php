<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OffboardingChecklist extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'reason',
        'notice_date',
        'last_working_date',
        'status',
        'completed_date',
        'notes',
        'exit_reason_detail',
        'handover_notes',
        'overall_experience_rating',
        'eligible_for_rehire',
    ];

    protected $casts = [
        'notice_date' => 'date',
        'last_working_date' => 'date',
        'completed_date' => 'date',
        'overall_experience_rating' => 'integer',
        'eligible_for_rehire' => 'boolean',
    ];

    public const REASONS = [
        'resigned' => 'Pengunduran Diri (Resign)',
        'contract_end' => 'Habis Masa Kontrak',
        'terminated' => 'Pemutusan Hubungan Kerja (PHK)',
        'retired' => 'Pensiun',
        'other' => 'Lainnya',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(OffboardingTask::class);
    }

    public function progressPercentage(): int
    {
        $total = $this->tasks()->count();
        if ($total === 0) {
            return 0;
        }

        $done = $this->tasks()->whereIn('status', ['completed', 'waived'])->count();
        return (int) round(($done / $total) * 100);
    }
}
