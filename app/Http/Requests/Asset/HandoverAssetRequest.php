<?php

namespace App\Http\Requests\Asset;

use App\Models\Asset;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HandoverAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('asset.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'asset_id' => [
                'required',
                'exists:assets,id',
            ],
            'employee_id' => [
                'required',
                'exists:employees,id',
            ],
            'handover_number' => ['required', 'string', 'max:100'],
            'assigned_date' => ['required', 'date'],
            'condition_on_assignment' => ['required', 'string', Rule::in([
                Asset::CONDITION_GOOD,
                Asset::CONDITION_FAIR,
                Asset::CONDITION_DAMAGED,
            ])],
            'assignment_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
