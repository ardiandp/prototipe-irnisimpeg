<?php

namespace App\Http\Requests\Performance;

use Illuminate\Foundation\Http\FormRequest;

class AssignPeriodIndicatorsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('performance.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'indicators' => ['required', 'array', 'min:1'],
            'indicators.*.indicator_id' => ['required', 'exists:performance_indicators,id'],
            'indicators.*.weight_percentage' => ['required', 'integer', 'min:1', 'max:100'],
            'indicators.*.target_value' => ['nullable', 'string', 'max:50'],
        ];
    }
}
