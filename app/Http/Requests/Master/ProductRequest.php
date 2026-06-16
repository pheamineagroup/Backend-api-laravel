<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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

            'category_id' => 'required|exists:categories,id',

            'name' => 'required|string|max:150',

            'barcode' => 'required|string|max:100|unique:products,barcode,' . $this->route('product'),

            'cost_price' => 'required|numeric|min:0',

            'price' => 'required|numeric|gte:cost_price',

            'qty' => 'nullable|integer|min:0',

            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [

            'category_id.required' => 'Category is required.',
            'category_id.exists' => 'Category does not exist.',

            'name.required' => 'Product name is required.',

            'barcode.required' => 'Barcode is required.',
            'barcode.unique' => 'Barcode already exists.',

            'cost_price.required' => 'Cost price is required.',
            'cost_price.numeric' => 'Cost price must be numeric.',

            'price.required' => 'Selling price is required.',
            'price.gte' => 'Selling price must be greater than or equal to cost price.',

            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be jpg, jpeg or png.',
            'image.max' => 'Image size must not exceed 2MB.',

        ];
    }
}