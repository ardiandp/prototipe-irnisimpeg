<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\Organization\StoreDepartmentRequest;
use App\Models\Company;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $departments = Department::with(['parent', 'manager'])
            ->withCount('positions')
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('cost_center', 'like', "%{$search}%");
            }))
            ->orderBy('code')
            ->paginate(15)
            ->withQueryString();

        $company = Company::first();
        $parentOptions = Department::orderBy('name')->pluck('name', 'id')->toArray();
        $managerOptions = User::orderBy('name')->pluck('name', 'id')->toArray();

        return view('organization.departments.index', compact(
            'departments',
            'company',
            'parentOptions',
            'managerOptions',
            'search'
        ));
    }

    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = true;

        Department::create($data);

        return redirect()
            ->route('organization.departments.index')
            ->with('success', 'Departemen baru berhasil ditambahkan.');
    }
}
