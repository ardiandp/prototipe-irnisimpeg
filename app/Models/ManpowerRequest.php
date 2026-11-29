<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManpowerRequest extends Model
{
    protected $fillable = [
        'request_number',
        'department_id',
        'position_id',
        'branch_id',
        'requested_by_user_id',
        'headcount_requested',
        'employment_type',
        'justification',
        'status',
        'target_start_date',
    ];

    protected function casts(): array
    {
        return [
            'headcount_requested' => 'integer',
            'target_start_date' => 'date',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_user_id');
    }

    public function vacancies(): HasMany
    {
        return $this->hasMany(JobVacancy::class);
    }
}
