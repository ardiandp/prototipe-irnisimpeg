<?php

namespace App\Http\Controllers\Asset;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asset\HandoverAssetRequest;
use App\Http\Requests\Asset\ReturnAssetRequest;
use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\Employee;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AssetAssignmentController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        // 1. Metric Counters
        $metrics = [
            'total_assignments' => AssetAssignment::count(),
            'active_assignments' => AssetAssignment::where('status', AssetAssignment::STATUS_ACTIVE)->count(),
            'returned_assignments' => AssetAssignment::where('status', AssetAssignment::STATUS_RETURNED)->count(),
            'available_assets_count' => Asset::where('status', Asset::STATUS_AVAILABLE)->count(),
        ];

        // 2. Query Assignments
        $query = AssetAssignment::query()->with([
            'asset.category',
            'employee.department',
            'assignedBy',
            'receivedBy',
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('handover_number', 'like', "%{$search}%")
                    ->orWhere('return_number', 'like', "%{$search}%")
                    ->orWhereHas('asset', function ($aQ) use ($search) {
                        $aQ->where('asset_code', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%")
                            ->orWhere('serial_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('employee', function ($eQ) use ($search) {
                        $eQ->where('full_name', 'like', "%{$search}%")
                            ->orWhere('employee_number', 'like', "%{$search}%");
                    });
            });
        }

        $assignments = $query->orderByDesc('id')->paginate(15)->withQueryString();

        // 3. Dropdown Options for Handover Modal
        $availableAssets = Asset::where('status', Asset::STATUS_AVAILABLE)->orderBy('name')->get();
        $employees = Employee::where('is_active', true)->orderBy('full_name')->get();

        return view('assets.assignments.index', compact(
            'metrics',
            'assignments',
            'availableAssets',
            'employees'
        ));
    }

    public function handover(HandoverAssetRequest $request): RedirectResponse
    {
        $asset = Asset::findOrFail($request->asset_id);

        if ($asset->status === Asset::STATUS_ASSIGNED) {
            return redirect()->back()
                ->withErrors(['asset_id' => "Aset {$asset->asset_code} saat ini sedang dipinjamkan kepada {$asset->currentEmployee?->full_name}. Kembalikan terlebih dahulu sebelum menyerahkan ke pegawai lain."])
                ->withInput();
        }

        $employee = Employee::findOrFail($request->employee_id);

        DB::transaction(function () use ($request, $asset, $employee) {
            // 1. Create Assignment record
            $assignment = AssetAssignment::create([
                'asset_id' => $asset->id,
                'employee_id' => $employee->id,
                'handover_number' => $request->handover_number,
                'assigned_date' => $request->assigned_date,
                'condition_on_assignment' => $request->condition_on_assignment,
                'assignment_notes' => $request->assignment_notes,
                'assigned_by_user_id' => $request->user()?->id,
                'status' => AssetAssignment::STATUS_ACTIVE,
            ]);

            // 2. Update Asset status and current_employee_id
            $asset->update([
                'status' => Asset::STATUS_ASSIGNED,
                'current_employee_id' => $employee->id,
                'condition' => $request->condition_on_assignment,
            ]);

            $this->auditLog->record(
                $request->user(),
                'asset.handover',
                "Penyerahan aset {$asset->name} ({$asset->asset_code}) kepada {$employee->full_name} [BAST: {$assignment->handover_number}]",
                $assignment,
                $request->validated()
            );
        });

        return redirect()->route('assets.assignments.index')
            ->with('success', "Aset '{$asset->name}' berhasil diserahkan kepada {$employee->full_name}.");
    }

    public function processReturn(ReturnAssetRequest $request, AssetAssignment $assignment): RedirectResponse
    {
        if ($assignment->status !== AssetAssignment::STATUS_ACTIVE) {
            return redirect()->back()
                ->with('error', 'Aset pada catatan riwayat ini telah dikembalikan sebelumnya.');
        }

        DB::transaction(function () use ($request, $assignment) {
            $asset = $assignment->asset;

            // 1. Update assignment record
            $assignment->update([
                'returned_date' => $request->returned_date,
                'return_number' => $request->return_number,
                'condition_on_return' => $request->condition_on_return,
                'return_notes' => $request->return_notes,
                'received_by_user_id' => $request->user()?->id,
                'status' => AssetAssignment::STATUS_RETURNED,
            ]);

            // 2. Update asset master record
            $asset->update([
                'status' => $request->next_asset_status,
                'condition' => $request->condition_on_return,
                'current_employee_id' => null,
            ]);

            $this->auditLog->record(
                $request->user(),
                'asset.returned',
                "Pengembalian aset {$asset->name} ({$asset->asset_code}) dari {$assignment->employee?->full_name} [BAST: {$assignment->return_number}]",
                $assignment,
                $request->validated()
            );
        });

        return redirect()->route('assets.assignments.index')
            ->with('success', "Pengembalian aset '{$assignment->asset?->name}' dari {$assignment->employee?->full_name} berhasil dicatat.");
    }
}
