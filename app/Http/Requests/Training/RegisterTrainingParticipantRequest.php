<?php

namespace App\Http\Requests\Training;

use Illuminate\Foundation\Http\FormRequest;

class RegisterTrainingParticipantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('training.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'training_schedule_id' => ['required', 'exists:training_schedules,id'],
            'employee_ids' => ['required', 'array', 'min:1'],
            'employee_ids.*' => ['required', 'exists:employees,id'],
            'registration_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
