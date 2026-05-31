<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id'  => ['required', 'string', Rule::exists('categories', 'id')],
            'name'         => ['required', 'string', 'max:100', Rule::unique('products', 'name')->ignore($this->route('id'))],
            'description'  => ['nullable', 'string', 'max:2000'],
            'price'        => ['required', 'numeric', 'min:0'],
            'stock'        => ['required', 'integer', 'min:0'],
            'is_active'    => ['boolean'],
            'images'       => ['nullable', 'array', 'max:5'],
            'images.*'     => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['string'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Please select a category.',
            'category_id.exists'   => 'The selected category does not exist.',
            'name.required'        => 'The product name is required.',
            'name.unique'          => 'This product name already exists.',
            'price.required'       => 'The price is required.',
            'price.numeric'        => 'The price must be a number.',
            'stock.required'       => 'The stock quantity is required.',
            'images.max'           => 'You may not upload more than 5 images.',
            'images.*.image'       => 'Each file must be an image.',
            'images.*.mimes'       => 'Images must be jpg, jpeg, png, or webp.',
            'images.*.max'         => 'Each image may not be greater than 2MB.',
        ];
    }
}
