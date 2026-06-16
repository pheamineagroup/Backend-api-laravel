<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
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

            'payable_type' => 'required|string',

            'payable_id' => 'required|integer',

            'amount' => 'required|numeric|min:0',

            'method' => 'required|in:Cash,ABA,ACLEDA,Card',

            'reference_no' => 'nullable|string|max:100',

            'status' => 'required|in:pending,paid,failed,refunded',

            'note' => 'nullable|string|max:255',

        ];
    }

    public function messages(): array
    {
        return [

            'amount.required' => 'Payment amount is required.',

            'method.required' => 'Payment method is required.',

            'status.required' => 'Payment status is required.',

        ];
    }
}