<?php

namespace App\Http\Requests\Advertiser;

use Illuminate\Foundation\Http\FormRequest;

class StoreDepositRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdvertiser() ?? false;
    }

    public function rules(): array
    {
        return [
            'gateway' => ['required', 'in:paypal,baridimob,manual_bank_transfer'],
            'amount' => ['required', 'numeric', 'min:10'],
            'gateway_reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
