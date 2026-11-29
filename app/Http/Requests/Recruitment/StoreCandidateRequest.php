<?php

namespace App\Http\Requests\Recruitment;

use Illuminate\Foundation\Http\FormRequest;

class StoreCandidateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('recruitment.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'job_vacancy_id' => ['required', 'exists:job_vacancies,id'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'source' => ['nullable', 'string', 'max:50'],
            'stage' => ['nullable', 'in:applied,screening,interview,offered,hired,rejected'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'expected_salary' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
