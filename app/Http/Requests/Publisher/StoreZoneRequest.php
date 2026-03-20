<?php

namespace App\Http\Requests\Publisher;

use App\Enums\AdType;
use App\Enums\AdZoneDisplayMode;
use Illuminate\Foundation\Http\FormRequest;

class StoreZoneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPublisher() ?? false;
    }

    public function rules(): array
    {
        return [
            'domain_id' => ['required', 'integer', 'exists:domains,id'],
            'name' => ['required', 'string', 'max:255'],
            'ad_type' => ['required', 'in:' . implode(',', AdType::options())],
            'display_mode' => ['required', 'in:' . implode(',', AdZoneDisplayMode::options())],
            'width' => ['nullable', 'integer', 'min:1'],
            'height' => ['nullable', 'integer', 'min:1'],
            'allowed_formats' => ['nullable', 'array'],
            'blocked_categories' => ['nullable', 'array'],
        ];
    }
}
