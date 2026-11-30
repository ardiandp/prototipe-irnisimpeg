<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\CareerTransition;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationStructureController extends Controller
{
    public function index(Request $request): View
    {
        // 1. Metric Counters
        $metrics = [
            'total_departments' => Department::where('is_active', true)->count(),
            'total_positions' => Position::where('is_active', true)->count(),
            'total_employees' => Employee::where('is_active', true)->count(),
            'total_transitions' => CareerTransition::count(),
        ];

        // 2. Departments with employee count and positions
        $departments = Department::where('is_active', true)
            ->withCount('employees')
            ->with([
                'positions' => fn ($q) => $q->where('is_active', true)->with(['jobGrade', 'employees']),
            ])
            ->orderBy('name')
            ->get();

        // 3. Hierarchical Positions Tree (Bagan Jabatan)
        $rootPositions = Position::whereNull('reports_to_position_id')
            ->where('is_active', true)
            ->with([
                'department',
                'jobGrade',
                'employees',
                'subordinates' => fn ($q) => $q->where('is_active', true)->with([
                    'department',
                    'jobGrade',
                    'employees',
                    'subordinates' => fn ($subQ) => $subQ->where('is_active', true)->with([
                        'department',
                        'jobGrade',
                        'employees',
                        'subordinates' => fn ($subSubQ) => $subSubQ->where('is_active', true)->with([
                            'department',
                            'jobGrade',
                            'employees',
                        ]),
                    ]),
                ]),
            ])
            ->get();

        // 4. Recent Organization Movements (Timeline Histori Organisasi)
        $recentTransitions = CareerTransition::query()
            ->with([
                'employee.department',
                'oldPosition',
                'newPosition',
                'oldDepartment',
                'newDepartment',
                'oldBranch',
                'newBranch',
                'approvedBy',
            ])
            ->orderByDesc('effective_date')
            ->orderByDesc('id')
            ->take(10)
            ->get();

        // 5. Branches summary
        $branches = Branch::where('is_active', true)->withCount('employees')->orderBy('name')->get();

        return view('organization.structure.index', compact(
            'metrics',
            'departments',
            'rootPositions',
            'recentTransitions',
            'branches'
        ));
    }
}
