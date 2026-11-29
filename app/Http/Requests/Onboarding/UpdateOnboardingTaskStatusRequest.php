<?php

namespace App\Http\Requests\Onboarding;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOnboardingTaskStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('onboarding.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:pending,completed,skipped'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
