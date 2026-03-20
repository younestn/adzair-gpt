<?php

namespace App\Http\Requests\AdServing;

use Illuminate\Foundation\Http\FormRequest;

class ServeAdRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'zone' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'url', 'max:2048'],
            'viewport' => ['nullable', 'string', 'max:50'],
            'referrer' => ['nullable', 'url', 'max:2048'],
            'lang' => ['nullable', 'string', 'max:10'],
        ];
    }
}
