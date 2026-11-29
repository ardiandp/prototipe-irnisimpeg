<?php

namespace App\Http\Requests\Offboarding;

use Illuminate\Foundation\Http\FormRequest;

class StoreOffboardingTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('onboarding.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'category' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:150'],
            'assigned_user_id' => ['nullable', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
        ];
    }
}
