<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OnboardingTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'onboarding_checklist_id',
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
        'Administrasi & HR',
        'Fasilitas & IT Hardware',
        'Akses Sistem & Akun',
        'Pengenalan Tim & Kantor',
        'Pelatihan Awal & SOP',
    ];

    public function checklist(): BelongsTo
    {
        return $this->belongsTo(OnboardingChecklist::class, 'onboarding_checklist_id');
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
