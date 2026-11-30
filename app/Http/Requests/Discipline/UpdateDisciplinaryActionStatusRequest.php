<?php

namespace App\Http\Requests\Discipline;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDisciplinaryActionStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('discipline.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:active,resolved,expired,cancelled'],
            'follow_up_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
