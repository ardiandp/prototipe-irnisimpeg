<?php

namespace App\Http\Requests\Recruitment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreManpowerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'department_id' => ['required', 'exists:departments,id'],
            'position_id' => ['required', 'exists:positions,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'headcount_requested' => ['required', 'integer', 'min:1', 'max:50'],
            'employment_type' => ['required', Rule::in(['permanent', 'contract', 'probation', 'intern'])],
            'target_start_date' => ['nullable', 'date'],
            'justification' => ['required', 'string', 'max:1000'],
        ];
    }
}
