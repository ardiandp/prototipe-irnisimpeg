<?php

namespace App\Http\Requests\Training;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrainingCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('training.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', 'unique:training_courses,code'],
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'in:technical,leadership,soft_skills,compliance'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'provider_type' => ['required', 'string', 'in:internal,external,online'],
            'provider_name' => ['nullable', 'string', 'max:150'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:500'],
            'cost_per_pax' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
            'prerequisites' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
