<?php

namespace App\Http\Controllers\Asset;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asset\StoreAssetCategoryRequest;
use App\Http\Requests\Asset\StoreAssetRequest;
use App\Http\Requests\Asset\UpdateAssetRequest;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Employee;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        // 1. Metric Counters
        $metrics = [
            'total_assets' => Asset::count(),
            'assigned_assets' => Asset::where('status', Asset::STATUS_ASSIGNED)->count(),
            'available_assets' => Asset::where('status', Asset::STATUS_AVAILABLE)->count(),
            'maintenance_assets' => Asset::where('status', Asset::STATUS_MAINTENANCE)->count(),
            'categories_count' => AssetCategory::where('is_active', true)->count(),
        ];

        // 2. Query Asset list
        $query = Asset::query()->with([
            'category',
            'branch',
            'company',
            'currentEmployee.department',
        ]);

        if ($request->filled('category_id')) {
            $query->where('asset_category_id', $request->query('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->query('condition'));
        }

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->query('branch_id'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('asset_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%")
                    ->orWhereHas('currentEmployee', function ($empQ) use ($search) {
                        $empQ->where('full_name', 'like', "%{$search}%")
                            ->orWhere('employee_number', 'like', "%{$search}%");
                    });
            });
        }

        $assets = $query->orderByDesc('id')->paginate(15)->withQueryString();

        // 3. Dropdown Resources
        $categories = AssetCategory::orderBy('name')->get();
        $branches = Branch::orderBy('name')->get();
        $companies = Company::orderBy('name')->get();
        $employees = Employee::where('is_active', true)->orderBy('full_name')->get();

        return view('assets.index', compact(
            'metrics',
            'assets',
            'categories',
            'branches',
            'companies',
            'employees'
        ));
    }

    public function store(StoreAssetRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // If assigned status but employee selected, link it
        if ($data['status'] === Asset::STATUS_ASSIGNED && empty($data['current_employee_id'])) {
            return redirect()->back()
                ->withErrors(['current_employee_id' => 'Pegawai penerima wajib dipilih jika status diatur "Digunakan Pegawai".'])
                ->withInput();
        }

        // If status is available, clear employee
        if ($data['status'] === Asset::STATUS_AVAILABLE) {
            $data['current_employee_id'] = null;
        }

        $asset = Asset::create($data);

        $this->auditLog->record(
            $request->user(),
            'asset.created',
            "Mendaftarkan aset baru {$asset->name} ({$asset->asset_code})",
            $asset,
            $data
        );

        return redirect()->route('assets.index')
            ->with('success', "Aset baru '{$asset->name}' [{$asset->asset_code}] berhasil ditambahkan.");
    }

    public function update(UpdateAssetRequest $request, Asset $asset): RedirectResponse
    {
        $data = $request->validated();

        if ($data['status'] === Asset::STATUS_AVAILABLE) {
            $data['current_employee_id'] = null;
        }

        $asset->update($data);

        $this->auditLog->record(
            $request->user(),
            'asset.updated',
            "Memperbarui data aset {$asset->name} ({$asset->asset_code})",
            $asset,
            $data
        );

        return redirect()->route('assets.index')
            ->with('success', "Data aset '{$asset->name}' berhasil diperbarui.");
    }

    public function storeCategory(StoreAssetCategoryRequest $request): RedirectResponse
    {
        $category = AssetCategory::create($request->validated());

        $this->auditLog->record(
            $request->user(),
            'asset.category_created',
            "Menambahkan kategori aset {$category->name} ({$category->code})",
            $category,
            $request->validated()
        );

        return redirect()->route('assets.index')
            ->with('success', "Kategori aset '{$category->name}' berhasil dibuat.");
    }
}
