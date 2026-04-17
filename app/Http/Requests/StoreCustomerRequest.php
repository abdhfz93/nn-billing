<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Customer::class);
    }

    public function rules(): array
    {
        return [
            'org_name'       => ['required', 'string', 'max:255'],
            'billing_entity' => ['nullable', 'string', 'max:255'],
            'industry'       => ['nullable', 'string', 'max:100'],
            'currency'       => ['nullable', 'string', 'size:3'],
            'contacts'       => ['nullable', 'array'],
            'contacts.*.type'        => ['required', 'in:org,billing,additional'],
            'contacts.*.name'        => ['required', 'string', 'max:255'],
            'contacts.*.email'       => ['nullable', 'email'],
            'contacts.*.phone'       => ['nullable', 'string', 'max:50'],
            'contacts.*.designation' => ['nullable', 'string', 'max:100'],
        ];
    }
}
