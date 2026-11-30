<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\DocumentCategory;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\DocumentCategorySeeder;
use Database\Seeders\EmployeeDocumentSeeder;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployeeDocumentTest extends TestCase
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

    public function test_authorized_user_can_view_documents_index(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();

        $response = $this->actingAs($hrManager)->get(route('documents.index'));
        $response->assertOk();
        $response->assertSee('Dokumen Pegawai');
        $response->assertSee('Total Dokumen');
        $response->assertSee('Terverifikasi');
        $response->assertSee('Kategori Dokumen');
        $response->assertSee('Identitas Diri (KTP / Paspor)');
    }

    public function test_unauthorized_user_cannot_view_documents_index(): void
    {
        $employee = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();

        $this->actingAs($employee)
            ->get(route('documents.index'))
            ->assertForbidden();
    }

    public function test_authorized_user_can_create_document_category(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();

        $response = $this->actingAs($hrManager)->post(route('documents.categories.store'), [
            'code' => 'SIM',
            'name' => 'Surat Izin Mengemudi (SIM A/C/B)',
            'description' => 'Lisensi mengemudi resmi untuk pengemudi dan staf operasional logistik.',
            'is_required' => false,
            'has_expiry' => true,
        ]);

        $response->assertRedirect(route('documents.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('document_categories', [
            'code' => 'SIM',
            'name' => 'Surat Izin Mengemudi (SIM A/C/B)',
            'has_expiry' => true,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'document.category_created',
            'actor_user_id' => $hrManager->id,
        ]);
    }

    public function test_authorized_user_can_toggle_category_status(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $category = DocumentCategory::where('code', 'BPJS')->firstOrFail();
        $initial = $category->is_active;

        $response = $this->actingAs($hrManager)->patch(route('documents.categories.toggle', $category));
        $response->assertRedirect(route('documents.index'));

        $this->assertSame(! $initial, $category->fresh()->is_active);
    }

    public function test_authorized_user_can_upload_employee_document(): void
    {
        Storage::fake('local');
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $employee = Employee::where('is_active', true)->firstOrFail();
        $category = DocumentCategory::where('code', 'KTP')->firstOrFail();

        $file = UploadedFile::fake()->create('ktp_test.pdf', 250, 'application/pdf');

        $response = $this->actingAs($hrManager)->post(route('documents.store'), [
            'employee_id' => $employee->id,
            'document_category_id' => $category->id,
            'document_number' => '3171098765432100',
            'title' => 'KTP Test Upload Pegawai',
            'document_file' => $file,
            'issue_date' => '2022-01-01',
            'status' => 'verified',
            'verification_notes' => 'Dokumen asli telah diperiksa langsung.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('employee_documents', [
            'employee_id' => $employee->id,
            'document_category_id' => $category->id,
            'title' => 'KTP Test Upload Pegawai',
            'document_number' => '3171098765432100',
            'status' => 'verified',
        ]);

        $doc = EmployeeDocument::where('title', 'KTP Test Upload Pegawai')->firstOrFail();
        Storage::disk('local')->assertExists($doc->file_path);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'document.uploaded',
            'actor_user_id' => $hrManager->id,
        ]);
    }

    public function test_document_access_control_for_download_and_preview(): void
    {
        Storage::fake('local');
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $employeeUser = User::where('email', 'employee@simpeg-irnis.test')->firstOrFail();
        $employee = $employeeUser->employee ?? Employee::firstOrFail();

        // Buat file dokumen untuk employee ini
        $category = DocumentCategory::firstOrFail();
        $filePath = "documents/{$employee->employee_number}/test_doc.pdf";
        Storage::disk('local')->put($filePath, 'Fake PDF content');

        $doc = EmployeeDocument::create([
            'employee_id' => $employee->id,
            'document_category_id' => $category->id,
            'title' => 'Kontrak Kerja Pegawai Test',
            'file_path' => $filePath,
            'file_name' => 'test_doc.pdf',
            'file_size' => 100,
            'mime_type' => 'application/pdf',
            'status' => 'verified',
        ]);

        // 1. HR Manager can download & preview
        $this->actingAs($hrManager)->get(route('documents.download', $doc))->assertOk();
        $this->actingAs($hrManager)->get(route('documents.preview', $doc))->assertOk();

        // 2. Owner employee can download & preview their own document
        $this->actingAs($employeeUser)->get(route('documents.download', $doc))->assertOk();
        $this->actingAs($employeeUser)->get(route('documents.preview', $doc))->assertOk();

        // 3. Another employee cannot download or preview
        $otherUser = User::factory()->create();
        $otherEmp = Employee::create([
            'company_id' => 1,
            'branch_id' => 1,
            'department_id' => 1,
            'position_id' => 1,
            'job_grade_id' => 1,
            'employee_number' => 'EMP-OTHER-999',
            'full_name' => 'Other Employee',
            'email' => 'other@simpeg-irnis.test',
            'join_date' => '2026-01-01',
            'employment_status' => 'permanent',
            'is_active' => true,
        ]);
        $otherUser->update(['employee_id' => $otherEmp->id]);

        $this->actingAs($otherUser)->get(route('documents.download', $doc))->assertForbidden();
        $this->actingAs($otherUser)->get(route('documents.preview', $doc))->assertForbidden();
    }

    public function test_authorized_user_can_verify_document(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $doc = EmployeeDocument::firstOrFail();

        $response = $this->actingAs($hrManager)->put(route('documents.verify', $doc), [
            'status' => 'verified',
            'verification_notes' => 'Telah disahkan oleh HR Compliance.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertSame('verified', $doc->fresh()->status);
        $this->assertSame('Telah disahkan oleh HR Compliance.', $doc->fresh()->verification_notes);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'document.verified',
            'actor_user_id' => $hrManager->id,
        ]);
    }

    public function test_employee_show_displays_documents_tab(): void
    {
        $hrManager = User::where('email', 'hr.manager@simpeg-irnis.test')->firstOrFail();
        $doc = EmployeeDocument::firstOrFail();
        $employee = $doc->employee;

        $response = $this->actingAs($hrManager)->get(route('employees.show', $employee));
        $response->assertOk();
        $response->assertSee('Documents');
        $response->assertSee($doc->title);
    }
}
