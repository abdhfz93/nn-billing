<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()->role, ['admin', 'billing']);
    }

    public function rules(): array
    {
        return [
            'price_item_id' => ['required', 'exists:price_items,id'],
            'unit_price'    => ['required', 'numeric', 'min:0'],
            'qty'           => ['required', 'integer', 'min:1'],
            'notes'         => ['nullable', 'string'],
        ];
    }
}
