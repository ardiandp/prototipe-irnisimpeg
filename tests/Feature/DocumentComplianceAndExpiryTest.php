<?php

namespace Tests\Feature;

use App\Models\DocumentCategory;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\DocumentCategorySeeder;
use Database\Seeders\EmployeeDocumentSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentComplianceAndExpiryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            DemoUserSeeder::class,
            RbacSeeder::class,
            OrganizationSeeder::class,
            EmployeeSeeder::class,
            DocumentCategorySeeder::class,
            EmployeeDocumentSeeder::class,
        ]);
    }

    public function test_authorized_user_can_view_document_compliance_dashboard(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();

        $response = $this->actingAs($hrManager)->get(route('documents.compliance'));
        $response->assertOk();
        $response->assertSee('Kelengkapan &amp; Kedaluwarsa Dokumen', false);
        $response->assertSee('Tingkat Kepatuhan');
        $response->assertSee('Dokumen Lengkap');
        $response->assertSee('Matriks Kelengkapan Berkas Wajib');
        $response->assertSee('KTP');
        $response->assertSee('NPWP');
    }

    public function test_unauthorized_user_cannot_view_document_compliance(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employee)
            ->get(route('documents.compliance'))
            ->assertForbidden();
    }

    public function test_compliance_matrix_shows_correct_records_and_categories(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $requiredCount = DocumentCategory::where('is_required', true)->count();
        $this->assertGreaterThan(0, $requiredCount);

        $response = $this->actingAs($hrManager)->get(route('documents.compliance'));
        $response->assertOk();

        // Check required categories are in view
        $requiredCategories = DocumentCategory::where('is_required', true)->get();
        foreach ($requiredCategories as $cat) {
            $response->assertSee($cat->code);
        }
    }

    public function test_filter_compliance_by_department_and_status(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $employee = Employee::firstOrFail();

        // Filter by employee's department
        $responseDept = $this->actingAs($hrManager)->get(route('documents.compliance', [
            'department_id' => $employee->department_id,
        ]));
        $responseDept->assertOk();
        $responseDept->assertSee($employee->full_name);

        // Filter by search
        $responseSearch = $this->actingAs($hrManager)->get(route('documents.compliance', [
            'search' => $employee->employee_number,
        ]));
        $responseSearch->assertOk();
        $responseSearch->assertSee($employee->full_name);

        // Filter by compliance status complete
        $responseComplete = $this->actingAs($hrManager)->get(route('documents.compliance', [
            'compliance_status' => 'complete',
        ]));
        $responseComplete->assertOk();
    }

    public function test_monitoring_tab_displays_expiring_and_expired_documents(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();

        // 1. Tab Expiry
        $response = $this->actingAs($hrManager)->get(route('documents.compliance', ['tab' => 'expiry']));
        $response->assertOk();
        $response->assertSee('Monitoring Masa Berlaku');

        // 2. Filter expired
        $responseExpired = $this->actingAs($hrManager)->get(route('documents.compliance', [
            'tab' => 'expiry',
            'expiry_timeframe' => 'expired',
        ]));
        $responseExpired->assertOk();

        // 3. Filter within 30 days
        $response30 = $this->actingAs($hrManager)->get(route('documents.compliance', [
            'tab' => 'expiry',
            'expiry_timeframe' => 'within_30',
        ]));
        $response30->assertOk();
    }
}
