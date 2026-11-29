<?php

namespace App\Http\Requests\Performance;

use Illuminate\Foundation\Http\FormRequest;

class SubmitManagerEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $appraisal = $this->route('appraisal');
        $user = $this->user();

        // Bisa diisi oleh atasan/evaluator atau HR / Super Admin
        if ($user->can('performance.manage')) {
            return true;
        }

        return $user->employee?->id === $appraisal->evaluator_employee_id;
    }

    public function rules(): array
    {
        return [
            'manager_summary' => ['nullable', 'string', 'max:2000'],
            'strengths' => ['nullable', 'string', 'max:2000'],
            'improvements' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'string', 'in:manager_review,completed'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'exists:performance_appraisal_items,id'],
            'items.*.manager_score' => ['required', 'numeric', 'min:1.00', 'max:5.00'],
            'items.*.manager_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
