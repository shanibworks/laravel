<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'address_id'      => ['required', 'integer', 'exists:addresses,id,user_id,' . ($this->user()?->id ?? 'null')],
            'notes'           => ['nullable', 'string', 'max:1000'],
            'payment_method'  => ['nullable', 'string', 'max:50'],
            'shipping_method' => ['nullable', 'string', 'max:100'],
        ];
    }
}