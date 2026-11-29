<?php

namespace App\Http\Requests\Offboarding;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOffboardingTaskStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('onboarding.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:pending,completed,waived'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
