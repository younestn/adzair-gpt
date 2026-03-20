<?php

namespace App\Http\Requests\Payments;

use Illuminate\Foundation\Http\FormRequest;

class CreateDepositCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdvertiser() ?? false;
    }

    public function rules(): array
    {
        return [
            'gateway' => ['required', 'in:stripe,paypal'],
            'amount' => ['required', 'numeric', 'min:10'],
        ];
    }
}
