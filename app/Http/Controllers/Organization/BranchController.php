<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\Organization\StoreBranchRequest;
use App\Models\Branch;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BranchController extends Controller
{
    public function index(): View
    {
        $company = Company::first();
        $branches = Branch::with('company')
            ->orderByDesc('is_headquarters')
            ->orderBy('code')
            ->paginate(15);

        return view('organization.branches.index', compact('company', 'branches'));
    }

    public function store(StoreBranchRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_headquarters'] = $request->boolean('is_headquarters');
        $data['is_active'] = true;

        Branch::create($data);

        return redirect()
            ->route('organization.branches.index')
            ->with('success', 'Cabang/lokasi baru berhasil ditambahkan.');
    }
}
