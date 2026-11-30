<?php

namespace Tests\Feature;

use App\Models\ApprovalRequest;
use App\Models\Employee;
use App\Models\EmployeeProfileRequest;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EssProfileTest extends TestCase
{
    use RefreshDatabase;

    protected User $employeeUser;
    protected User $otherEmployeeUser;
    protected User $hrManager;
    protected Employee $employee;
    protected Employee $otherEmployee;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            DemoUserSeeder::class,
            RbacSeeder::class,
            OrganizationSeeder::class,
            EmployeeSeeder::class,
        ]);

        $this->employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $this->employee = Employee::where('user_id', $this->employeeUser->id)->firstOrFail();

        $this->hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();

        // Cari pegawai lain yang juga punya akun
        $this->otherEmployee = Employee::where('id', '!=', $this->employee->id)->whereNotNull('user_id')->firstOrFail();
        $this->otherEmployeeUser = $this->otherEmployee->user;
    }

    public function test_employee_can_view_own_profile_page(): void
    {
        $response = $this->actingAs($this->employeeUser)->get(route('ess.profile.show'));

        $response->assertStatus(200);
        $response->assertSee('Profil Saya &amp; Pengajuan Data', false);
        $response->assertSee($this->employee->full_name);
        $response->assertSee($this->employee->employee_number);
        $response->assertSee('Data Personal');
        $response->assertSee('Pekerjaan');
        $response->assertSee('Riwayat Pengajuan Perubahan Data');
    }

    public function test_employee_can_submit_profile_change_request(): void
    {
        $payload = [
            'phone' => '089988776655',
            'address' => 'Jl. Mawar Melati Indah No. 42 Jakarta Selatan',
            'marital_status' => 'married',
            'emergency_contact_name' => 'Siti Nurhaliza (Istri)',
            'emergency_contact_phone' => '081122334455',
            'reason' => 'Perubahan status menikah dan pindah alamat rumah baru.',
        ];

        $response = $this->actingAs($this->employeeUser)->post(route('ess.profile.request'), $payload);

        $response->assertRedirect(route('ess.profile.show'));
        $response->assertSessionHas('success');

        // Cek tersimpan di employee_profile_requests
        $this->assertDatabaseHas('employee_profile_requests', [
            'employee_id' => $this->employee->id,
            'user_id' => $this->employeeUser->id,
            'status' => EmployeeProfileRequest::STATUS_PENDING,
            'reason' => 'Perubahan status menikah dan pindah alamat rumah baru.',
        ]);

        // Cek terhubung ke approval workflow inbox
        $this->assertDatabaseHas('approval_requests', [
            'request_type' => 'profile_change',
            'requestable_type' => EmployeeProfileRequest::class,
            'requester_user_id' => $this->employeeUser->id,
            'requester_employee_id' => $this->employee->id,
            'status' => 'pending',
        ]);
    }

    public function test_profile_change_fails_if_no_fields_changed(): void
    {
        // Kirim data yang sama persis tanpa ada perbedaan
        $payload = [
            'phone' => $this->employee->phone,
            'address' => $this->employee->address,
            'marital_status' => $this->employee->marital_status,
            'emergency_contact_name' => $this->employee->emergency_contact_name,
            'emergency_contact_phone' => $this->employee->emergency_contact_phone,
            'reason' => 'Tidak ada perubahan apa pun.',
        ];

        $response = $this->actingAs($this->employeeUser)->post(route('ess.profile.request'), $payload);

        $response->assertSessionHas('error');
    }
}
