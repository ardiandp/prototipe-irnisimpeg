<?php

namespace App\Http\Requests\Performance;

use Illuminate\Foundation\Http\FormRequest;

class SubmitSelfAssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $appraisal = $this->route('appraisal');
        $user = $this->user();

        // Bisa diisi oleh pegawai yang bersangkutan atau role berwenang (HR / Super Admin)
        if ($user->can('performance.manage')) {
            return true;
        }

        return $user->employee?->id === $appraisal->employee_id;
    }

    public function rules(): array
    {
        return [
            'self_summary' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'exists:performance_appraisal_items,id'],
            'items.*.actual_value' => ['nullable', 'string', 'max:100'],
            'items.*.self_score' => ['required', 'numeric', 'min:1.00', 'max:5.00'],
            'items.*.self_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
