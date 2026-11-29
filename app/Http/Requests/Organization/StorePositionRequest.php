<?php

namespace App\Http\Requests\Organization;

use Illuminate\Foundation\Http\FormRequest;

class StorePositionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'department_id' => ['nullable', 'exists:departments,id'],
            'job_grade_id' => ['nullable', 'exists:job_grades,id'],
            'reports_to_position_id' => ['nullable', 'exists:positions,id'],
            'code' => ['required', 'string', 'max:20', 'unique:positions,code'],
            'title' => ['required', 'string', 'max:150'],
            'is_managerial' => ['nullable', 'boolean'],
        ];
    }
}
