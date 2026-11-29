<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\Organization\StorePositionRequest;
use App\Models\Department;
use App\Models\JobGrade;
use App\Models\Position;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PositionController extends Controller
{
    public function index(Request $request): View
    {
        $departmentId = $request->query('department_id');

        $positions = Position::with(['department', 'jobGrade', 'reportsTo'])
            ->when($departmentId, fn ($q) => $q->where('department_id', $departmentId))
            ->orderBy('code')
            ->paginate(15)
            ->withQueryString();

        $departments = Department::orderBy('name')->pluck('name', 'id')->toArray();
        $grades = JobGrade::orderBy('level')->get();
        $gradeOptions = $grades->mapWithKeys(fn ($g) => [$g->id => "{$g->code} - {$g->name}"])->toArray();
        $positionOptions = Position::orderBy('title')->pluck('title', 'id')->toArray();

        return view('organization.positions.index', compact(
            'positions',
            'departments',
            'grades',
            'gradeOptions',
            'positionOptions',
            'departmentId'
        ));
    }

    public function store(StorePositionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_managerial'] = $request->boolean('is_managerial');
        $data['is_active'] = true;

        Position::create($data);

        return redirect()
            ->route('organization.positions.index')
            ->with('success', 'Jabatan baru berhasil ditambahkan.');
    }
}
