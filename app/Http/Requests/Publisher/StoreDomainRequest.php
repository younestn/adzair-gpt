<?php

namespace App\Http\Requests\Publisher;

use App\Enums\DomainVerificationMethod;
use Illuminate\Foundation\Http\FormRequest;

class StoreDomainRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPublisher() ?? false;
    }

    public function rules(): array
    {
        return [
            'domain' => ['required', 'string', 'max:255', 'unique:domains,domain'],
            'category' => ['required', 'string', 'max:50'],
            'monthly_visits' => ['nullable', 'integer', 'min:0'],
            'adult_allowed' => ['nullable', 'boolean'],
            'verification_method' => ['required', 'in:' . implode(',', DomainVerificationMethod::options())],
        ];
    }
}
