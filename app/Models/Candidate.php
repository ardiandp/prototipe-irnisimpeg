<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_vacancy_id',
        'hired_employee_id',
        'candidate_number',
        'name',
        'email',
        'phone',
        'source',
        'stage',
        'rating',
        'expected_salary',
        'notes',
        'resume_path',
        'applied_date',
        'hired_date',
    ];

    protected $casts = [
        'rating' => 'integer',
        'applied_date' => 'date',
        'hired_date' => 'date',
    ];

    public const STAGES = [
        'applied' => 'Applied',
        'screening' => 'Screening',
        'interview' => 'Interview',
        'offered' => 'Offered',
        'hired' => 'Hired',
        'rejected' => 'Rejected',
    ];

    public function jobVacancy(): BelongsTo
    {
        return $this->belongsTo(JobVacancy::class);
    }

    public function hiredEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'hired_employee_id');
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(CandidateInterview::class);
    }
}
