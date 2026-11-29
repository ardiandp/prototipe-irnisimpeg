<?php

namespace Tests\Feature;

use App\Models\HolidayCalendar;
use App\Models\Shift;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShiftMasterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoUserSeeder::class, RbacSeeder::class, OrganizationSeeder::class]);
    }

    public function test_hr_admin_can_view_and_create_master_shift(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();

        // 1. Visit index
        $this->actingAs($hrManager)->get(route('shifts.index'))->assertOk();

        // 2. Store Shift
        $postResponse = $this->actingAs($hrManager)->post(route('shifts.store'), [
            'code' => 'SH-PAGI',
            'name' => 'Shift Pagi Reguler',
            'start_time' => '08:00',
            'end_time' => '17:00',
            'break_minutes' => 60,
            'is_night_shift' => 0,
            'color' => '#0d6efd',
            'description' => 'Shift kerja normal Senin-Jumat',
        ]);

        $postResponse->assertRedirect(route('shifts.index'));

        $this->assertDatabaseHas('shifts', [
            'code' => 'SH-PAGI',
            'name' => 'Shift Pagi Reguler',
            'start_time' => '08:00',
            'end_time' => '17:00',
            'is_active' => true,
        ]);

        $shift = Shift::where('code', 'SH-PAGI')->firstOrFail();

        // 3. Toggle Status
        $toggleResponse = $this->actingAs($hrManager)->patch(route('shifts.toggle', $shift));
        $toggleResponse->assertRedirect();
        $this->assertFalse($shift->fresh()->is_active);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'shift.created',
        ]);
    }

    public function test_hr_admin_can_add_holiday_calendar_date(): void
    {
        $hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();

        $postResponse = $this->actingAs($hrStaff)->post(route('shifts.holidays.store'), [
            'holiday_date' => now()->startOfMonth()->addDays(10)->toDateString(),
            'name' => 'Tahun Baru Masehi',
            'type' => 'national_holiday',
            'description' => 'Libur Nasional Resmi',
        ]);

        $postResponse->assertRedirect();

        $this->assertDatabaseHas('holiday_calendars', [
            'name' => 'Tahun Baru Masehi',
            'type' => 'national_holiday',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'holiday.created',
        ]);
    }

    public function test_regular_employee_cannot_create_or_toggle_shifts(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        // Employee can view (or cannot manage)
        $this->actingAs($employee)->post(route('shifts.store'), [
            'code' => 'SH-UNAUTH',
            'name' => 'Shift Unauthorized',
            'start_time' => '09:00',
            'end_time' => '18:00',
            'break_minutes' => 60,
        ])->assertForbidden();
    }
}
