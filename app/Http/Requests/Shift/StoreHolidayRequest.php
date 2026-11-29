<?php

namespace App\Http\Requests\Shift;

use Illuminate\Foundation\Http\FormRequest;

class StoreHolidayRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('shift.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'holiday_date' => ['required', 'date', 'unique:holiday_calendars,holiday_date'],
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:national_holiday,collective_leave,company_holiday'],
            'description' => ['nullable', 'string'],
        ];
    }
}
