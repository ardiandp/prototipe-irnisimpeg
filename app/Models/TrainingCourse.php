<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingCourse extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'category',
        'department_id',
        'provider_type',
        'provider_name',
        'duration_hours',
        'cost_per_pax',
        'description',
        'prerequisites',
        'is_active',
    ];

    protected $casts = [
        'duration_hours' => 'integer',
        'cost_per_pax' => 'float',
        'is_active' => 'boolean',
    ];

    public const CATEGORIES = [
        'technical' => 'Teknis & Fungsional',
        'leadership' => 'Kepemimpinan & Manajemen',
        'soft_skills' => 'Komunikasi & Soft Skills',
        'compliance' => 'Kepatuhan, Regulasi & K3',
    ];

    public const PROVIDER_TYPES = [
        'internal' => 'Internal In-House IRNIS',
        'external' => 'Lembaga Pelatihan Eksternal',
        'online' => 'Online E-Learning / Sertifikasi',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(TrainingSchedule::class);
    }
}
