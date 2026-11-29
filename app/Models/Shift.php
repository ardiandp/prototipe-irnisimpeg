<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'start_time',
        'end_time',
        'break_minutes',
        'is_night_shift',
        'color',
        'description',
        'is_active',
    ];

    protected $casts = [
        'break_minutes' => 'integer',
        'is_night_shift' => 'boolean',
        'is_active' => 'boolean',
    ];
}
