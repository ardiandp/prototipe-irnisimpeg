<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\EmployeeLeaveBalance;
use App\Models\LeaveType;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\AssetSeeder;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Database\Seeders\TimeTransactionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EssDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $employeeUser;
    protected User $unauthorizedUser;
    protected Employee $employee;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            DemoUserSeeder::class,
            RbacSeeder::class,
            OrganizationSeeder::class,
            EmployeeSeeder::class,
            TimeTransactionSeeder::class,
            AssetSeeder::class,
        ]);

        $this->employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $this->employee = Employee::where('user_id', $this->employeeUser->id)->firstOrFail();

        // Buat user tanpa role / permission ess.view
        $this->unauthorizedUser = User::factory()->create();
    }

    public function test_unauthorized_user_cannot_access_ess_dashboard(): void
    {
        $response = $this->actingAs($this->unauthorizedUser)->get(route('ess.index'));
        $response->assertStatus(403);
    }

    public function test_employee_can_access_own_ess_dashboard(): void
    {
        $response = $this->actingAs($this->employeeUser)->get(route('ess.index'));

        $response->assertStatus(200);
        $response->assertSee('Employee Self Service');
        $response->assertSee($this->employee->full_name);
        $response->assertSee($this->employee->employee_number);
        $response->assertSee('Presensi Hari Ini');
        $response->assertSee('Saldo Cuti Anda');
        $response->assertSee('Rekap Bulan Ini');
    }

    public function test_ess_dashboard_displays_real_data_from_database(): void
    {
        $leaveType = LeaveType::firstOrFail();

        // Alokasikan saldo cuti
        EmployeeLeaveBalance::updateOrCreate(
            ['employee_id' => $this->employee->id, 'leave_type_id' => $leaveType->id, 'year' => 2026],
            ['beginning_balance' => 12, 'used_balance' => 3, 'remaining_balance' => 9]
        );

        // Buat absensi hari ini (hapus record lama jika sudah ada di tanggal yang sama)
        AttendanceRecord::where('employee_id', $this->employee->id)
            ->whereDate('attendance_date', Carbon::today())
            ->delete();

        AttendanceRecord::create([
            'employee_id' => $this->employee->id,
            'attendance_date' => Carbon::today()->format('Y-m-d'),
            'check_in_time' => '08:15:00',
            'check_out_time' => '17:05:00',
            'status' => 'present',
        ]);

        $response = $this->actingAs($this->employeeUser)->get(route('ess.index'));

        $response->assertStatus(200);
        $response->assertSee('08:15');
        $response->assertSee('17:05');
        $response->assertSee($leaveType->name);
        $response->assertSee('9 Hari');
    }
}
