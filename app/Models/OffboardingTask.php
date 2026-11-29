<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OffboardingTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'offboarding_checklist_id',
        'assigned_user_id',
        'category',
        'title',
        'description',
        'due_date',
        'status',
        'completed_at',
        'completed_by_user_id',
        'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime',
    ];

    public const CATEGORIES = [
        'Asset & Fasilitas Kantor',
        'Akses Akun & IT',
        'Handover Tugas & Proyek',
        'Administrasi, Benefit & Payroll',
    ];

    public function checklist(): BelongsTo
    {
        return $this->belongsTo(OffboardingChecklist::class, 'offboarding_checklist_id');
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function completedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by_user_id');
    }
}
