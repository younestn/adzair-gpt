<?php

namespace App\Http\Requests\Advertiser;

use App\Enums\AdType;
use App\Enums\BidModel;
use Illuminate\Foundation\Http\FormRequest;

class StoreCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdvertiser() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'ad_type' => ['required', 'in:' . implode(',', AdType::options())],
            'bid_model' => ['required', 'in:' . implode(',', BidModel::options())],
            'bid_amount' => ['required', 'numeric', 'min:0.0001'],
            'total_budget' => ['required', 'numeric', 'min:1'],
            'daily_budget' => ['nullable', 'numeric', 'min:1'],
            'frequency_cap' => ['nullable', 'integer', 'min:1', 'max:50'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ];
    }
}
