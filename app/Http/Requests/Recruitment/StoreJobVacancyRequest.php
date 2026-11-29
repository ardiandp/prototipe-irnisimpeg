<?php

namespace App\Http\Requests\Recruitment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJobVacancyRequest extends FormRequest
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
            'manpower_request_id' => ['nullable', 'exists:manpower_requests,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'position_id' => ['required', 'exists:positions,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'title' => ['required', 'string', 'max:150'],
            'quota' => ['required', 'integer', 'min:1', 'max:50'],
            'status' => ['required', Rule::in(['draft', 'open', 'closed'])],
            'closing_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
