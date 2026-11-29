<?php

namespace App\Http\Requests\Recruitment;

use Illuminate\Foundation\Http\FormRequest;

class EvaluateCandidateInterviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('recruitment.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:completed,cancelled,scheduled'],
            'rating' => ['required_if:status,completed', 'nullable', 'integer', 'min:1', 'max:5'],
            'recommendation' => ['required_if:status,completed', 'nullable', 'in:recommended,consider,not_recommended'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
