<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EmployeeProfileController extends Controller
{
    public function storeFamily(Request $request, Employee $employee): RedirectResponse
    {
        Gate::authorize('update', $employee);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'relationship' => ['required', 'string', 'max:30'],
            'birth_date' => ['nullable', 'date'],
            'phone' => ['nullable', 'string', 'max:50'],
            'is_dependent' => ['nullable', 'boolean'],
        ]);

        $data['is_dependent'] = $request->boolean('is_dependent');
        $employee->families()->create($data);

        return redirect()
            ->route('employees.show', ['employee' => $employee, 'tab' => 'family'])
            ->with('success', 'Data keluarga berhasil ditambahkan.');
    }

    public function storeEducation(Request $request, Employee $employee): RedirectResponse
    {
        Gate::authorize('update', $employee);

        $data = $request->validate([
            'level' => ['required', 'string', 'max:30'],
            'institution' => ['required', 'string', 'max:150'],
            'major' => ['nullable', 'string', 'max:150'],
            'graduation_year' => ['nullable', 'integer', 'min:1950', 'max:2100'],
        ]);

        $employee->educations()->create($data);

        return redirect()
            ->route('employees.show', ['employee' => $employee, 'tab' => 'education'])
            ->with('success', 'Riwayat pendidikan berhasil ditambahkan.');
    }

    public function storeWorkHistory(Request $request, Employee $employee): RedirectResponse
    {
        Gate::authorize('update', $employee);

        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'position_title' => ['required', 'string', 'max:150'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $employee->workHistories()->create($data);

        return redirect()
            ->route('employees.show', ['employee' => $employee, 'tab' => 'work-history'])
            ->with('success', 'Riwayat pekerjaan berhasil ditambahkan.');
    }
}
