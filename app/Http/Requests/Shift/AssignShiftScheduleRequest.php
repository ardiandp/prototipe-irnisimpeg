<?php

namespace App\Http\Requests\Shift;

use Illuminate\Foundation\Http\FormRequest;

class AssignShiftScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('shift.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'employee_ids' => ['required', 'array', 'min:1'],
            'employee_ids.*' => ['exists:employees,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'shift_id' => ['nullable', 'exists:shifts,id'],
            'is_day_off' => ['nullable', 'boolean'],
            'days_of_week' => ['nullable', 'array'], // [1, 2, 3, 4, 5] for Mon-Fri
            'days_of_week.*' => ['integer', 'between:0,6'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }
}
