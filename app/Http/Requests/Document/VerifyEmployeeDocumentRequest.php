<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class VerifyEmployeeDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('document.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:verified,rejected,pending'],
            'verification_notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
