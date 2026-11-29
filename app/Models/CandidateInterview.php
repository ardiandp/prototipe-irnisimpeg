<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CandidateInterview extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidate_id',
        'interviewer_user_id',
        'interview_type',
        'scheduled_at',
        'location',
        'status',
        'rating',
        'recommendation',
        'notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'rating' => 'integer',
    ];

    public const TYPES = [
        'hr' => 'Wawancara HR',
        'user' => 'Wawancara User / Atasan',
        'technical' => 'Tes & Wawancara Teknis',
        'board' => 'Wawancara Direksi / Manajemen',
    ];

    public const RECOMMENDATIONS = [
        'recommended' => 'Direkomendasikan Lolos',
        'consider' => 'Dipertimbangkan (Cadangan)',
        'not_recommended' => 'Tidak Direkomendasikan',
    ];

    public const STATUSES = [
        'scheduled' => 'Dijadwalkan',
        'completed' => 'Selesai Dievaluasi',
        'cancelled' => 'Dibatalkan',
    ];

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function interviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'interviewer_user_id');
    }
}
