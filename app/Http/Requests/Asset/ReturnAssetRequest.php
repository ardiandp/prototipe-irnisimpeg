<?php

namespace App\Http\Requests\Asset;

use App\Models\Asset;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReturnAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('asset.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'returned_date' => ['required', 'date'],
            'return_number' => ['required', 'string', 'max:100'],
            'condition_on_return' => ['required', 'string', Rule::in([
                Asset::CONDITION_GOOD,
                Asset::CONDITION_FAIR,
                Asset::CONDITION_DAMAGED,
                Asset::CONDITION_UNDER_REPAIR,
                Asset::CONDITION_DISPOSED,
            ])],
            'return_notes' => ['nullable', 'string', 'max:1000'],
            'next_asset_status' => ['required', 'string', Rule::in([
                Asset::STATUS_AVAILABLE,
                Asset::STATUS_MAINTENANCE,
                Asset::STATUS_DISPOSED,
            ])],
        ];
    }
}
