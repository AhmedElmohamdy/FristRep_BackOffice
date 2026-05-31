<?php

namespace App\Http\Requests\Slider;

use Illuminate\Foundation\Http\FormRequest;

class StoreSliderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['nullable', 'string', 'max:100'],
            'subtitle'    => ['nullable', 'string', 'max:200'],
            'button_text' => ['nullable', 'string', 'max:50'],
            'button_url'  => ['nullable', 'string', 'max:255'],
            'image'       => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3048'],
            'sort_order'  => ['nullable', 'integer', 'min:0'],
            'is_active'   => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'The slider image is required.',
            'image.image'    => 'The file must be an image.',
            'image.mimes'    => 'The image must be jpg, jpeg, png, or webp.',
            'image.max'      => 'The image may not be greater than 3MB.',
        ];
    }
}
