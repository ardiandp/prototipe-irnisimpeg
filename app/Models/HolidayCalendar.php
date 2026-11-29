<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HolidayCalendar extends Model
{
    use HasFactory;

    protected $fillable = [
        'holiday_date',
        'name',
        'type',
        'description',
    ];

    protected $casts = [
        'holiday_date' => 'date',
    ];

    public const TYPES = [
        'national_holiday' => 'Hari Libur Nasional',
        'collective_leave' => 'Cuti Bersama',
        'company_holiday' => 'Libur Khusus Perusahaan',
    ];
}
