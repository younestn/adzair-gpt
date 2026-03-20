<?php

namespace App\Http\Requests\Publisher;

use Illuminate\Foundation\Http\FormRequest;

class StoreWithdrawalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPublisher() ?? false;
    }

    public function rules(): array
    {
        return [
            'gateway' => ['required', 'in:paypal,bank_transfer,mobile_money,flixy_ccp'],
            'amount' => ['required', 'numeric', 'min:50'],
            'account_label' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:100'],
        ];
    }
}
