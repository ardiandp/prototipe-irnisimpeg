<?php

namespace App\Http\Requests\Performance;

use Illuminate\Foundation\Http\FormRequest;

class StorePerformanceIndicatorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('performance.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', 'unique:performance_indicators,code'],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'in:core,functional,behavioral'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'measurement_unit' => ['required', 'string', 'in:percentage,numeric,rating_scale,currency'],
            'target_value' => ['required', 'string', 'max:50'],
            'default_weight' => ['required', 'integer', 'min:1', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
