<?php

namespace App\Http\Requests\Discipline;

use Illuminate\Foundation\Http\FormRequest;

class StoreDisciplinaryActionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('discipline.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'action_type' => ['required', 'in:verbal_warning,written_warning_1,written_warning_2,written_warning_3,suspension,demotion_penalty'],
            'letter_number' => ['required', 'string', 'max:100'],
            'incident_date' => ['required', 'date'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'violation_category' => ['required', 'in:attendance,code_of_conduct,performance,safety,financial'],
            'severity_level' => ['required', 'in:minor,moderate,severe'],
            'description' => ['required', 'string', 'max:2000'],
            'penalty_details' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'in:active,resolved,expired,cancelled'],
            'follow_up_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'employee_id.required' => 'Pegawai wajib dipilih.',
            'action_type.required' => 'Jenis tindakan disiplin / SP wajib ditentukan.',
            'letter_number.required' => 'Nomor surat sanksi / SP wajib diisi.',
            'incident_date.required' => 'Tanggal kejadian pelanggaran wajib diisi.',
            'start_date.required' => 'Tanggal mulai sanksi wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal berakhir sanksi harus sama atau setelah tanggal mulai.',
            'violation_category.required' => 'Kategori pelanggaran tata tertib wajib dipilih.',
            'severity_level.required' => 'Tingkat keparahan pelanggaran wajib ditentukan.',
            'description.required' => 'Kronologi dan uraian pelanggaran wajib diisi.',
        ];
    }
}
