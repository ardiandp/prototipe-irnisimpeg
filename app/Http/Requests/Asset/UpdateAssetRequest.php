<?php

namespace App\Http\Requests\Asset;

use App\Models\Asset;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('asset.manage') ?? false;
    }

    public function rules(): array
    {
        $asset = $this->route('asset');
        $assetId = $asset instanceof Asset ? $asset->id : $asset;

        return [
            'name' => ['required', 'string', 'max:150'],
            'asset_category_id' => ['required', 'exists:asset_categories,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model_type' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:100', Rule::unique('assets', 'serial_number')->ignore($assetId)],
            'purchase_date' => ['nullable', 'date'],
            'purchase_cost' => ['nullable', 'numeric', 'min:0'],
            'condition' => ['required', 'string', Rule::in([
                Asset::CONDITION_GOOD,
                Asset::CONDITION_FAIR,
                Asset::CONDITION_DAMAGED,
                Asset::CONDITION_UNDER_REPAIR,
                Asset::CONDITION_DISPOSED,
            ])],
            'status' => ['required', 'string', Rule::in([
                Asset::STATUS_AVAILABLE,
                Asset::STATUS_ASSIGNED,
                Asset::STATUS_MAINTENANCE,
                Asset::STATUS_DISPOSED,
                Asset::STATUS_LOST,
            ])],
            'current_employee_id' => ['nullable', 'exists:employees,id'],
            'specifications' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
