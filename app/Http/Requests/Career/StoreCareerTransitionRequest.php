<?php

namespace App\Http\Requests\Career;

use Illuminate\Foundation\Http\FormRequest;

class StoreCareerTransitionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('career.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'transition_type' => ['required', 'in:promotion,mutation,demotion'],
            'letter_number' => ['required', 'string', 'max:100'],
            'effective_date' => ['required', 'date'],
            'new_branch_id' => ['nullable', 'exists:branches,id'],
            'new_department_id' => ['nullable', 'exists:departments,id'],
            'new_position_id' => ['nullable', 'exists:positions,id'],
            'new_job_grade_id' => ['nullable', 'exists:job_grades,id'],
            'new_manager_id' => ['nullable', 'exists:employees,id'],
            'reason' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'apply_to_employee' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'employee_id.required' => 'Pegawai wajib dipilih.',
            'transition_type.required' => 'Jenis pergerakan karier wajib ditentukan.',
            'letter_number.required' => 'Nomor Surat Keputusan (SK) wajib diisi.',
            'effective_date.required' => 'Tanggal efektif berlaku wajib diisi.',
            'reason.required' => 'Alasan / pertimbangan pergerakan karier wajib dijelaskan.',
        ];
    }
}
