<?php

namespace App\Http\Controllers\Document;

use App\Http\Controllers\Controller;
use App\Http\Requests\Document\StoreDocumentCategoryRequest;
use App\Http\Requests\Document\StoreEmployeeDocumentRequest;
use App\Http\Requests\Document\VerifyEmployeeDocumentRequest;
use App\Models\Department;
use App\Models\DocumentCategory;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeeDocumentController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        // 1. Metric Counters
        $metrics = [
            'total_documents' => EmployeeDocument::count(),
            'total_verified' => EmployeeDocument::where('status', EmployeeDocument::STATUS_VERIFIED)->count(),
            'expiring_soon' => EmployeeDocument::whereNotNull('expiry_date')
                ->where('expiry_date', '>=', Carbon::today())
                ->where('expiry_date', '<=', Carbon::today()->addDays(30))
                ->count(),
            'active_categories' => DocumentCategory::where('is_active', true)->count(),
        ];

        // 2. Query Documents with filters
        $query = EmployeeDocument::query()->with([
            'employee.department',
            'employee.position',
            'category',
            'verifiedBy',
            'uploadedBy',
        ]);

        if ($request->filled('category_id')) {
            $query->where('document_category_id', $request->query('category_id'));
        }

        if ($request->filled('department_id')) {
            $deptId = $request->query('department_id');
            $query->whereHas('employee', fn ($q) => $q->where('department_id', $deptId));
        }

        if ($request->filled('status')) {
            $status = $request->query('status');
            if ($status === 'expired') {
                $query->whereNotNull('expiry_date')->where('expiry_date', '<', Carbon::today());
            } elseif ($status === 'expiring_soon') {
                $query->whereNotNull('expiry_date')
                    ->where('expiry_date', '>=', Carbon::today())
                    ->where('expiry_date', '<=', Carbon::today()->addDays(30));
            } else {
                $query->where('status', $status);
            }
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('document_number', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($empQ) use ($search) {
                        $empQ->where('full_name', 'like', "%{$search}%")
                            ->orWhere('employee_number', 'like', "%{$search}%");
                    });
            });
        }

        $documents = $query->orderByDesc('id')->paginate(15)->withQueryString();

        // 3. Dropdowns
        $categories = DocumentCategory::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $employees = Employee::where('is_active', true)->orderBy('full_name')->get();

        return view('documents.index', compact(
            'metrics',
            'documents',
            'categories',
            'departments',
            'employees'
        ));
    }

    public function compliance(Request $request): View
    {
        $today = Carbon::today();

        // 1. Master Kategori Wajib
        $requiredCategories = DocumentCategory::where('is_required', true)
            ->where('is_active', true)
            ->orderBy('id')
            ->get();
        $totalRequired = max(1, $requiredCategories->count());

        // 2. Query Pegawai dengan dokumen
        $empQuery = Employee::where('is_active', true)
            ->with(['department', 'position', 'branch', 'documents.category']);

        if ($request->filled('department_id')) {
            $empQuery->where('department_id', $request->query('department_id'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $empQuery->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('employee_number', 'like', "%{$search}%");
            });
        }

        $allEmployees = $empQuery->orderBy('full_name')->get();

        // 3. Hitung Matriks Kepatuhan per Pegawai
        $complianceRecords = $allEmployees->map(function ($emp) use ($requiredCategories, $totalRequired, $today) {
            $verifiedDocs = $emp->documents->where('status', EmployeeDocument::STATUS_VERIFIED);
            $verifiedCategoryIds = $verifiedDocs->pluck('document_category_id')->unique()->toArray();

            $fulfilledCount = 0;
            $matrix = [];
            foreach ($requiredCategories as $cat) {
                $isFulfilled = in_array($cat->id, $verifiedCategoryIds);
                if ($isFulfilled) {
                    $fulfilledCount++;
                }
                $doc = $verifiedDocs->firstWhere('document_category_id', $cat->id);
                $matrix[$cat->id] = [
                    'fulfilled' => $isFulfilled,
                    'document' => $doc,
                    'is_expired' => $doc?->expiry_date && $doc->expiry_date->lt($today),
                    'is_expiring_soon' => $doc?->expiry_date && $doc->expiry_date->gte($today) && $doc->expiry_date->diffInDays($today) <= 30,
                ];
            }

            $percentage = round(($fulfilledCount / $totalRequired) * 100);
            $hasExpired = $emp->documents->contains(fn ($d) => $d->expiry_date && $d->expiry_date->lt($today));
            $hasExpiringSoon = $emp->documents->contains(fn ($d) => $d->expiry_date && $d->expiry_date->gte($today) && $d->expiry_date->diffInDays($today) <= 30);

            return [
                'employee' => $emp,
                'fulfilled_count' => $fulfilledCount,
                'total_required' => $totalRequired,
                'percentage' => $percentage,
                'is_complete' => $percentage === 100,
                'has_expired' => $hasExpired,
                'has_expiring_soon' => $hasExpiringSoon,
                'matrix' => $matrix,
            ];
        });

        // 4. Filter Kepatuhan (Status)
        if ($request->filled('compliance_status')) {
            $status = $request->query('compliance_status');
            $complianceRecords = $complianceRecords->filter(function ($item) use ($status) {
                return match ($status) {
                    'complete' => $item['is_complete'],
                    'incomplete' => ! $item['is_complete'],
                    'has_expired' => $item['has_expired'],
                    'has_expiring' => $item['has_expiring_soon'],
                    default => true,
                };
            })->values();
        }

        // 5. Expiry Tracking Query (Monitoring Masa Berlaku)
        $expiryQuery = EmployeeDocument::query()
            ->whereNotNull('expiry_date')
            ->with(['employee.department', 'category']);

        if ($request->filled('expiry_timeframe')) {
            $tf = $request->query('expiry_timeframe');
            if ($tf === 'expired') {
                $expiryQuery->where('expiry_date', '<', $today);
            } elseif ($tf === 'within_30') {
                $expiryQuery->where('expiry_date', '>=', $today)
                    ->where('expiry_date', '<=', $today->copy()->addDays(30));
            } elseif ($tf === 'within_60') {
                $expiryQuery->where('expiry_date', '>=', $today)
                    ->where('expiry_date', '<=', $today->copy()->addDays(60));
            } elseif ($tf === 'within_90') {
                $expiryQuery->where('expiry_date', '>=', $today)
                    ->where('expiry_date', '<=', $today->copy()->addDays(90));
            }
        }

        $expiringDocuments = $expiryQuery->orderBy('expiry_date', 'asc')->paginate(15)->withQueryString();

        // 6. Metrics Kepatuhan
        $totalEmpCount = max(1, Employee::where('is_active', true)->count());
        $fullyCompliantCount = Employee::where('is_active', true)
            ->get()
            ->filter(function ($emp) use ($requiredCategories, $totalRequired) {
                $verifiedCatIds = $emp->documents
                    ->where('status', EmployeeDocument::STATUS_VERIFIED)
                    ->pluck('document_category_id')
                    ->unique();
                $fulfilled = $requiredCategories->whereIn('id', $verifiedCatIds)->count();
                return $fulfilled === $totalRequired;
            })
            ->count();

        $metrics = [
            'total_employees' => $totalEmpCount,
            'fully_compliant' => $fullyCompliantCount,
            'compliance_rate' => round(($fullyCompliantCount / $totalEmpCount) * 100),
            'total_expired' => EmployeeDocument::whereNotNull('expiry_date')->where('expiry_date', '<', $today)->count(),
            'total_expiring_soon' => EmployeeDocument::whereNotNull('expiry_date')
                ->where('expiry_date', '>=', $today)
                ->where('expiry_date', '<=', $today->copy()->addDays(30))
                ->count(),
        ];

        $departments = Department::orderBy('name')->get();

        return view('documents.compliance', compact(
            'metrics',
            'requiredCategories',
            'complianceRecords',
            'expiringDocuments',
            'departments'
        ));
    }

    public function storeCategory(StoreDocumentCategoryRequest $request): RedirectResponse
    {
        $category = DocumentCategory::create([
            'code' => strtoupper($request->code),
            'name' => $request->name,
            'description' => $request->description,
            'is_required' => $request->boolean('is_required'),
            'has_expiry' => $request->boolean('has_expiry'),
            'is_active' => true,
        ]);

        $this->auditLog->record(
            $request->user(),
            'document.category_created',
            "Membuat kategori dokumen '{$category->name}' ({$category->code})",
            $category,
            $request->validated()
        );

        return redirect()->route('documents.index')
            ->with('success', "Kategori dokumen '{$category->name}' berhasil ditambahkan.");
    }

    public function toggleCategory(DocumentCategory $category): RedirectResponse
    {
        $category->update(['is_active' => ! $category->is_active]);

        $this->auditLog->record(
            request()->user(),
            'document.category_toggled',
            "Mengubah status kategori '{$category->name}' menjadi " . ($category->is_active ? 'Aktif' : 'Nonaktif'),
            $category
        );

        return redirect()->route('documents.index')
            ->with('success', "Status kategori '{$category->name}' berhasil diperbarui.");
    }

    public function store(StoreEmployeeDocumentRequest $request): RedirectResponse
    {
        $employee = Employee::findOrFail($request->employee_id);
        $file = $request->file('document_file');

        // Simpan file ke direktori privat (bukan direktori publik)
        $dir = "documents/{$employee->employee_number}";
        $path = $file->store($dir, 'local');

        $status = $request->input('status', EmployeeDocument::STATUS_VERIFIED);
        $verifiedAt = $status === EmployeeDocument::STATUS_VERIFIED ? now() : null;
        $verifiedBy = $status === EmployeeDocument::STATUS_VERIFIED ? $request->user()?->id : null;

        $doc = EmployeeDocument::create([
            'employee_id' => $employee->id,
            'document_category_id' => $request->document_category_id,
            'document_number' => $request->document_number,
            'title' => $request->title,
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getClientMimeType(),
            'issue_date' => $request->issue_date,
            'expiry_date' => $request->expiry_date,
            'status' => $status,
            'verification_notes' => $request->verification_notes,
            'verified_by_user_id' => $verifiedBy,
            'verified_at' => $verifiedAt,
            'uploaded_by_user_id' => $request->user()?->id,
        ]);

        $this->auditLog->record(
            $request->user(),
            'document.uploaded',
            "Mengunggah dokumen '{$doc->title}' untuk pegawai {$employee->full_name}",
            $doc,
            [
                'document_id' => $doc->id,
                'file_name' => $doc->file_name,
                'file_size' => $doc->file_size,
            ]
        );

        return redirect()->back()
            ->with('success', "Dokumen '{$doc->title}' untuk {$employee->full_name} berhasil diunggah.");
    }

    public function download(Request $request, EmployeeDocument $document): StreamedResponse|BinaryFileResponse
    {
        // Kontrol akses dokumen
        $this->authorizeDocumentAccess($request, $document);

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'File dokumen tidak ditemukan pada penyimpanan server.');
        }

        return Storage::disk('local')->download($document->file_path, $document->file_name);
    }

    public function preview(Request $request, EmployeeDocument $document): BinaryFileResponse
    {
        // Kontrol akses dokumen
        $this->authorizeDocumentAccess($request, $document);

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'File dokumen tidak ditemukan pada penyimpanan server.');
        }

        $fullPath = Storage::disk('local')->path($document->file_path);

        return response()->file($fullPath, [
            'Content-Type' => $document->mime_type ?? 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $document->file_name . '"',
        ]);
    }

    public function verify(VerifyEmployeeDocumentRequest $request, EmployeeDocument $document): RedirectResponse
    {
        $newStatus = $request->status;

        $document->update([
            'status' => $newStatus,
            'verification_notes' => $request->verification_notes,
            'verified_by_user_id' => $request->user()?->id,
            'verified_at' => now(),
        ]);

        $this->auditLog->record(
            $request->user(),
            'document.verified',
            "Memperbarui status verifikasi dokumen '{$document->title}' menjadi '{$newStatus}'",
            $document,
            $request->validated()
        );

        return redirect()->back()
            ->with('success', "Status verifikasi dokumen '{$document->title}' berhasil diperbarui.");
    }

    private function authorizeDocumentAccess(Request $request, EmployeeDocument $document): void
    {
        $user = $request->user();

        // 1. Jika punya permission document.view, diperbolehkan
        if ($user?->hasPermission('document.view')) {
            return;
        }

        // 2. Jika merupakan pemilik dokumen (ESS), diperbolehkan
        if ($user?->employee && $user->employee->id === $document->employee_id) {
            return;
        }

        abort(403, 'Anda tidak memiliki hak akses untuk melihat atau mengunduh dokumen ini.');
    }
}
