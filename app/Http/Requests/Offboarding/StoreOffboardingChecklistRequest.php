<?php

namespace App\Http\Requests\Offboarding;

use Illuminate\Foundation\Http\FormRequest;

class StoreOffboardingChecklistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('onboarding.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'reason' => ['required', 'in:resigned,contract_end,terminated,retired,other'],
            'notice_date' => ['nullable', 'date'],
            'last_working_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'use_template' => ['nullable', 'boolean'],
        ];
    }
}
