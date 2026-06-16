<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseRequest extends FormRequest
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

            'supplier_id' => 'required|exists:suppliers,id',

            'purchase_date' => 'required|date',

            'status' => 'nullable|in:pending,completed,cancelled',

            'items' => 'required|array|min:1',

            'items.*.product_id' => 'required|exists:products,id',

            'items.*.qty' => 'required|integer|min:1',

            'items.*.price' => 'required|numeric|min:0',

        ];
    }

    public function messages(): array
    {
        return [

            'supplier_id.required' => 'Supplier is required.',

            'supplier_id.exists' => 'Supplier not found.',

            'items.required' => 'Purchase items are required.',

            'items.*.product_id.exists' => 'Product not found.',

        ];
    }
}