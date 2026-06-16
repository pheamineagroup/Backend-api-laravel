<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class SaleRequest extends FormRequest
{
    /**
     * Authorize the request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules.
     */
    public function rules(): array
    {
        return [

            'customer_id' => 'nullable|exists:customers,id',

            'payment_method' => 'required|in:Cash,ABA,ACLEDA,Card',

            'discount' => 'nullable|numeric|min:0',

            'tax' => 'nullable|numeric|min:0',

            'paid_amount' => 'required|numeric|min:0',

            'items' => 'required|array|min:1',

            'items.*.product_id' => 'required|exists:products,id',

            'items.*.qty' => 'required|integer|min:1',

        ];
    }

    public function messages(): array
    {
        return [

            'payment_method.required' => 'Payment method is required.',

            'paid_amount.required' => 'Paid amount is required.',

            'items.required' => 'Sale items are required.',

        ];
    }
}