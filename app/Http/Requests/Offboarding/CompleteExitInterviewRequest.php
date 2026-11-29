<?php

namespace App\Http\Requests\Offboarding;

use Illuminate\Foundation\Http\FormRequest;

class CompleteExitInterviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('onboarding.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'exit_reason_detail' => ['nullable', 'string'],
            'handover_notes' => ['nullable', 'string'],
            'overall_experience_rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'eligible_for_rehire' => ['required', 'boolean'],
            'deactivate_employee' => ['nullable', 'boolean'],
        ];
    }
}
