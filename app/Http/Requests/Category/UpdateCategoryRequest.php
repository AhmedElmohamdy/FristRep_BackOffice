<?php

namespace App\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($this->route('id'))],
            'description' => ['nullable', 'string', 'max:500'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active'   => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'   => 'The category name is required.',
            'name.unique'     => 'This category name already exists.',
            'name.max'        => 'The name may not be greater than 100 characters.',
            'description.max' => 'The description may not be greater than 500 characters.',
            'image.image'     => 'The file must be an image.',
            'image.mimes'     => 'The image must be a jpg, jpeg, png, or webp.',
            'image.max'       => 'The image may not be greater than 2MB.',
        ];
    }
}
