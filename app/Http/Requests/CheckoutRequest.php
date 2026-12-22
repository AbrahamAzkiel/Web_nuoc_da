<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $customerRules = $this->user() === null
            ? ['required', 'string', 'max:255']
            : ['sometimes', 'required', 'string', 'max:255'];
        $emailRules = $this->user() === null
            ? ['required', 'email', 'max:255']
            : ['sometimes', 'required', 'email', 'max:255'];

        return [
            'customer_name' => $customerRules,
            'customer_email' => $emailRules,
            'phone' => ['required', 'string', 'regex:/^(?=(?:\D*\d){8,15}\D*$)\+?[0-9][0-9\s().-]*[0-9]$/', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'delivery_area' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'checkout_token' => ['nullable', 'uuid'],
            'confirm_price_change' => ['sometimes', 'boolean'],
        ];
    }
}
