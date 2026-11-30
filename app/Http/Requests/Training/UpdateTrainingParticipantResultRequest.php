<?php

namespace App\Http\Requests\Training;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTrainingParticipantResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('training.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:registered,attended,passed,failed,cancelled'],
            'pre_test_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'post_test_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'attendance_percentage' => ['required', 'integer', 'min:0', 'max:100'],
            'certificate_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
