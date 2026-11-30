<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\DisciplinaryAction;
use App\Models\DocumentCategory;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Models\User;
use Database\Seeders\AssetSeeder;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\DisciplinaryActionSeeder;
use Database\Seeders\DocumentCategorySeeder;
use Database\Seeders\EmployeeDocumentSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SensitiveDataControlTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $hrManager;
    protected User $hrStaff;
    protected User $deptManager;
    protected User $assetOfficer;
    protected User $recruiter;
    protected User $payrollOfficer;
    protected User $employeeUser;

    protected Employee $employeeA;
    protected Employee $employeeB;
    protected EmployeeDocument $documentA;
    protected DisciplinaryAction $disciplineA;
    protected Asset $assetA;
    protected AssetAssignment $assignmentA;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->seed([
            DemoUserSeeder::class,
            RbacSeeder::class,
            OrganizationSeeder::class,
            EmployeeSeeder::class,
            DocumentCategorySeeder::class,
            EmployeeDocumentSeeder::class,
            DisciplinaryActionSeeder::class,
            AssetSeeder::class,
        ]);

        $this->superAdmin = User::where('email', 'admin@simpeg-irnis.test')->firstOrFail();
        $this->hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $this->hrStaff = User::where('email', 'hr.staff@simpeg-irnis.test')->firstOrFail();
        $this->deptManager = User::where('email', 'manager@simpeg-irnis.test')->firstOrFail();
        $this->assetOfficer = User::where('email', 'asset@simpeg-irnis.test')->firstOrFail();
        $this->recruiter = User::where('email', 'recruiter@simpeg-irnis.test')->firstOrFail();
        $this->payrollOfficer = User::where('email', 'payroll@simpeg-irnis.test')->firstOrFail();
        $this->employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        // Pegawai A (terhubung dengan employeeUser)
        $this->employeeA = Employee::where('user_id', $this->employeeUser->id)->firstOrFail();

        // Pegawai B (pegawai lain)
        $this->employeeB = Employee::where('id', '!=', $this->employeeA->id)->firstOrFail();

        // Simpan file dummy untuk dokumen pegawai A
        $filePathA = 'employee-documents/' . $this->employeeA->id . '/test_ktp.pdf';
        Storage::disk('local')->put($filePathA, 'Dummy Sensitive Content KTP Pegawai A');

        $catKtp = DocumentCategory::where('code', 'KTP')->firstOrFail();
        $this->documentA = EmployeeDocument::create([
            'employee_id' => $this->employeeA->id,
            'document_category_id' => $catKtp->id,
            'title' => 'KTP Elektronik Pegawai A',
            'file_path' => $filePathA,
            'file_name' => 'test_ktp.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 1024,
            'issue_date' => '2020-01-01',
            'status' => EmployeeDocument::STATUS_VERIFIED,
            'uploaded_by_user_id' => $this->hrStaff->id,
        ]);

        // Catatan disiplin untuk Pegawai A
        $this->disciplineA = DisciplinaryAction::create([
            'employee_id' => $this->employeeA->id,
            'action_type' => DisciplinaryAction::TYPE_WRITTEN_WARNING_1,
            'letter_number' => 'SP/TEST/2026/001',
            'incident_date' => '2026-06-01',
            'start_date' => '2026-06-02',
            'end_date' => '2026-12-02',
            'violation_category' => 'code_of_conduct',
            'severity_level' => DisciplinaryAction::SEVERITY_MODERATE,
            'description' => 'Catatan sanksi disiplin rahasia kepegawaian.',
            'status' => DisciplinaryAction::STATUS_ACTIVE,
            'authorized_by_user_id' => $this->hrManager->id,
        ]);

        // Aset dan assignment untuk Pegawai A
        $this->assetA = Asset::where('status', Asset::STATUS_AVAILABLE)->firstOrFail();
        $this->assignmentA = AssetAssignment::create([
            'asset_id' => $this->assetA->id,
            'employee_id' => $this->employeeA->id,
            'handover_number' => 'BAST-TEST-SEC-01',
            'assigned_date' => '2026-07-01',
            'condition_on_assignment' => Asset::CONDITION_GOOD,
            'status' => AssetAssignment::STATUS_ACTIVE,
            'assigned_by_user_id' => $this->assetOfficer->id,
        ]);
        $this->assetA->update([
            'status' => Asset::STATUS_ASSIGNED,
            'current_employee_id' => $this->employeeA->id,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | 1. KONTROL AKSES DOKUMEN PEGAWAI (M11)
    |--------------------------------------------------------------------------
    */

    public function test_document_owner_can_download_and_preview_own_document(): void
    {
        // Pegawai A berhak mengunduh dan mempratinjau dokumen miliknya sendiri
        $responseDownload = $this->actingAs($this->employeeUser)->get(route('documents.download', $this->documentA));
        $responseDownload->assertOk();

        $responsePreview = $this->actingAs($this->employeeUser)->get(route('documents.preview', $this->documentA));
        $responsePreview->assertOk();
    }

    public function test_unauthorized_user_cannot_download_other_employee_document(): void
    {
        // Gunakan role 'employee'
        $empRole = \App\Models\Role::where('name', 'employee')->firstOrFail();

        // Buat user pegawai lain C
        $otherUser = User::factory()->create();
        $otherUser->roles()->attach($empRole);
        $otherEmp = Employee::factory()->create(['user_id' => $otherUser->id]);

        // Pegawai C mencoba mengunduh dokumen Pegawai A -> Harus 403 Forbidden
        $responseDownload = $this->actingAs($otherUser)->get(route('documents.download', $this->documentA));
        $responseDownload->assertForbidden();

        $responsePreview = $this->actingAs($otherUser)->get(route('documents.preview', $this->documentA));
        $responsePreview->assertForbidden();
    }

    public function test_roles_without_document_view_permission_cannot_access_document_compliance(): void
    {
        // Recruiter, Payroll Officer, dan Employee biasa tidak boleh membuka modul dokumen
        $this->actingAs($this->recruiter)->get(route('documents.index'))->assertForbidden();
        $this->actingAs($this->recruiter)->get(route('documents.compliance'))->assertForbidden();

        $this->actingAs($this->payrollOfficer)->get(route('documents.index'))->assertForbidden();
        $this->actingAs($this->payrollOfficer)->get(route('documents.compliance'))->assertForbidden();

        $this->actingAs($this->employeeUser)->get(route('documents.index'))->assertForbidden();
        $this->actingAs($this->employeeUser)->get(route('documents.compliance'))->assertForbidden();
    }

    public function test_authorized_hr_can_access_document_management_and_compliance(): void
    {
        // HR Staff & HR Manager dapat melihat index dan compliance
        $this->actingAs($this->hrStaff)->get(route('documents.index'))->assertOk();
        $this->actingAs($this->hrStaff)->get(route('documents.compliance'))->assertOk();

        $this->actingAs($this->hrManager)->get(route('documents.index'))->assertOk();
        $this->actingAs($this->hrManager)->get(route('documents.compliance'))->assertOk();
    }

    /*
    |--------------------------------------------------------------------------
    | 2. KONTROL AKSES CATATAN DISIPLIN & SANKSI (M12)
    |--------------------------------------------------------------------------
    */

    public function test_disciplinary_records_are_strictly_forbidden_for_unauthorized_roles(): void
    {
        // Akses route index disiplin ditolak untuk non-HR
        $this->actingAs($this->employeeUser)->get(route('discipline.index'))->assertForbidden();
        $this->actingAs($this->deptManager)->get(route('discipline.index'))->assertForbidden();
        $this->actingAs($this->recruiter)->get(route('discipline.index'))->assertForbidden();
        $this->actingAs($this->assetOfficer)->get(route('discipline.index'))->assertForbidden();
        $this->actingAs($this->payrollOfficer)->get(route('discipline.index'))->assertForbidden();
    }

    public function test_unauthorized_roles_cannot_store_or_update_disciplinary_action(): void
    {
        $payload = [
            'employee_id' => $this->employeeB->id,
            'action_type' => DisciplinaryAction::TYPE_WRITTEN_WARNING_1,
            'letter_number' => 'SP/HACK/001',
            'incident_date' => '2026-06-01',
            'start_date' => '2026-06-02',
            'violation_category' => 'attendance',
            'severity_level' => DisciplinaryAction::SEVERITY_MINOR,
            'description' => 'Unauthorized breach attempt',
        ];

        // Dept Manager tidak boleh menerbitkan SP
        $this->actingAs($this->deptManager)->post(route('discipline.store'), $payload)->assertForbidden();

        // Pegawai tidak boleh memperbarui status sanksi
        $this->actingAs($this->employeeUser)->patch(route('discipline.status', $this->disciplineA), [
            'status' => DisciplinaryAction::STATUS_RESOLVED,
        ])->assertForbidden();
    }

    public function test_employee_profile_hides_discipline_tab_from_non_hr_viewers(): void
    {
        // Department Manager melihat profil Pegawai A di departemennya -> Tab disiplin tidak boleh tampak
        $deptResponse = $this->actingAs($this->deptManager)->get(route('employees.show', $this->employeeA));
        $deptResponse->assertOk();
        $deptResponse->assertDontSee('Catatan Disiplin');
        $deptResponse->assertDontSee($this->disciplineA->letter_number);

        // HR Staff melihat profil Pegawai A -> Tab disiplin terlihat
        $hrResponse = $this->actingAs($this->hrStaff)->get(route('employees.show', $this->employeeA));
        $hrResponse->assertOk();
        $hrResponse->assertSee('Catatan Disiplin');
        $hrResponse->assertSee($this->disciplineA->letter_number);
    }

    /*
    |--------------------------------------------------------------------------
    | 3. KONTROL AKSES ASET & PENYERAHAN INVENTARIS (M15)
    |--------------------------------------------------------------------------
    */

    public function test_asset_management_routes_are_protected_by_permissions(): void
    {
        // Non-asset role tidak boleh mengakses index aset
        $this->actingAs($this->employeeUser)->get(route('assets.index'))->assertForbidden();
        $this->actingAs($this->employeeUser)->get(route('assets.assignments.index'))->assertForbidden();

        $this->actingAs($this->recruiter)->get(route('assets.index'))->assertForbidden();
        $this->actingAs($this->recruiter)->get(route('assets.assignments.index'))->assertForbidden();

        // Asset Officer & HR Manager boleh mengakses
        $this->actingAs($this->assetOfficer)->get(route('assets.index'))->assertOk();
        $this->actingAs($this->assetOfficer)->get(route('assets.assignments.index'))->assertOk();

        $this->actingAs($this->hrManager)->get(route('assets.index'))->assertOk();
        $this->actingAs($this->hrManager)->get(route('assets.assignments.index'))->assertOk();
    }

    public function test_unauthorized_user_cannot_perform_asset_handover_or_return(): void
    {
        // Pegawai mencoba menyerahkan aset -> Ditolak 403
        $this->actingAs($this->employeeUser)->post(route('assets.assignments.handover'), [
            'asset_id' => $this->assetA->id,
            'employee_id' => $this->employeeB->id,
            'handover_number' => 'BAST-ILLEGAL-01',
            'assigned_date' => '2026-08-01',
            'condition_on_assignment' => Asset::CONDITION_GOOD,
        ])->assertForbidden();

        // Dept Manager mencoba konfirmasi pengembalian -> Ditolak 403
        $this->actingAs($this->deptManager)->put(route('assets.assignments.return', $this->assignmentA), [
            'return_number' => 'BAST-RET-ILLEGAL',
            'returned_date' => '2026-08-05',
            'condition_on_return' => Asset::CONDITION_GOOD,
            'next_asset_status' => Asset::STATUS_AVAILABLE,
        ])->assertForbidden();
    }
}
