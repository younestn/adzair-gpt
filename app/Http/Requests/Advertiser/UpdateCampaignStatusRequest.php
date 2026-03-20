<?php

namespace App\Http\Requests\Advertiser;

use App\Enums\CampaignStatus;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCampaignStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdvertiser() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:' . implode(',', CampaignStatus::manageable())],
        ];
    }
}
