<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'brands' => 'required|array|min:1',
            'brands.*.name' => 'required|string|max:255',
            'brands.*.detail' => 'required|string',
            'brands.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'brands.*.price' => 'required|numeric|min:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Product name is required.',
            'description.required' => 'Product description is required.',
            'brands.required' => 'At least one brand is required.',
            'brands.min' => 'At least one brand must be provided.',
            'brands.*.name.required' => 'Brand name is required.',
            'brands.*.detail.required' => 'Brand detail is required.',
            'brands.*.image.image' => 'Brand image must be a valid image file.',
            'brands.*.image.mimes' => 'Brand image must be jpeg, png, jpg, or gif.',
            'brands.*.image.max' => 'Brand image must not exceed 2MB.',
            'brands.*.price.required' => 'Brand price is required.',
            'brands.*.price.numeric' => 'Brand price must be a number.',
            'brands.*.price.min' => 'Brand price must be greater than or equal to 0.',
        ];
    }
}