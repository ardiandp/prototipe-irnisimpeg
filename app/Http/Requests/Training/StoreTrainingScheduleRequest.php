<?php

namespace App\Http\Requests\Training;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrainingScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('training.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'training_course_id' => ['required', 'exists:training_courses,id'],
            'batch_code' => ['required', 'string', 'max:30'],
            'trainer_name' => ['required', 'string', 'max:150'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'start_time' => ['nullable'],
            'end_time' => ['nullable'],
            'location' => ['required', 'string', 'max:150'],
            'max_participants' => ['required', 'integer', 'min:1', 'max:200'],
            'status' => ['required', 'string', 'in:scheduled,ongoing,completed,cancelled'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
