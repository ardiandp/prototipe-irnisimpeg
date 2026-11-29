<?php

namespace App\Http\Requests\Performance;

use Illuminate\Foundation\Http\FormRequest;

class GenerateAppraisalsBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('performance.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'performance_period_id' => ['required', 'exists:performance_periods,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
        ];
    }
}
