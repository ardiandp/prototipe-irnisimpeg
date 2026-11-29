<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'shift_id',
        'attendance_date',
        'check_in_time',
        'check_out_time',
        'status',
        'late_minutes',
        'early_leave_minutes',
        'work_hours_minutes',
        'check_in_location',
        'check_out_location',
        'notes',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'late_minutes' => 'integer',
        'early_leave_minutes' => 'integer',
        'work_hours_minutes' => 'integer',
    ];

    public const STATUSES = [
        'present' => 'Tepat Waktu (Hadir)',
        'late' => 'Terlambat',
        'early_leave' => 'Pulang Cepat',
        'absent' => 'Alpha / Tanpa Keterangan',
        'on_leave' => 'Cuti / Izin',
        'day_off' => 'Hari Libur / Off',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }
}
