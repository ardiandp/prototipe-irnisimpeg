<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_schedule_id',
        'employee_id',
        'registration_date',
        'status',
        'pre_test_score',
        'post_test_score',
        'attendance_percentage',
        'certificate_number',
        'certificate_path',
        'feedback_rating',
        'feedback_notes',
        'notes',
        'registered_by_user_id',
    ];

    protected $casts = [
        'registration_date' => 'date',
        'pre_test_score' => 'float',
        'post_test_score' => 'float',
        'attendance_percentage' => 'integer',
        'feedback_rating' => 'integer',
    ];

    public const STATUS_REGISTERED = 'registered';
    public const STATUS_ATTENDED = 'attended';
    public const STATUS_PASSED = 'passed';
    public const STATUS_FAILED = 'failed';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_REGISTERED => 'Terdaftar (Menunggu Pelaksanaan)',
        self::STATUS_ATTENDED => 'Sedang Mengikuti / Hadir',
        self::STATUS_PASSED => 'Lulus (Sertifikasi Diterbitkan)',
        self::STATUS_FAILED => 'Tidak Lulus',
        self::STATUS_CANCELLED => 'Dibatalkan',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(TrainingSchedule::class, 'training_schedule_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by_user_id');
    }
}
