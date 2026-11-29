<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobVacancy extends Model
{
    protected $fillable = [
        'manpower_request_id',
        'department_id',
        'position_id',
        'branch_id',
        'code',
        'title',
        'quota',
        'status',
        'published_at',
        'closing_date',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'published_at' => 'date',
            'closing_date' => 'date',
        ];
    }

    public function manpowerRequest(): BelongsTo
    {
        return $this->belongsTo(ManpowerRequest::class);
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

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }
}
