<?php

namespace App\Http\Requests\Performance;

use Illuminate\Foundation\Http\FormRequest;

class StorePerformancePeriodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('performance.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'period_type' => ['required', 'string', 'in:annual,semester,quarterly'],
            'year' => ['required', 'integer', 'min:2020', 'max:2035'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'appraisal_due_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'string', 'in:draft,active,closed'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
