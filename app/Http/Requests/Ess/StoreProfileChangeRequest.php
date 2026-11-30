<?php

namespace App\Http\Requests\Ess;

use Illuminate\Foundation\Http\FormRequest;

class StoreProfileChangeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('ess.view') ?? false;
    }

    public function rules(): array
    {
        return [
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'marital_status' => ['nullable', 'in:single,married,widowed,divorced'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:30'],
            'reason' => ['required', 'string', 'max:1000'],
        ];
    }
}
