<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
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

            'name' => 'required|string|max:100|unique:categories,name,' . $this->route('category'),

            'description' => 'nullable|string|max:255',

            'status' => 'nullable|boolean',

        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [

            'name.required' => 'Category name is required.',

            'name.unique' => 'Category name already exists.',

            'name.max' => 'Category name may not be greater than 100 characters.',

        ];
    }
}