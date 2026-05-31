<?php

namespace App\Http\Requests\AboutUs;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutUsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:5000'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3048'],
            'video_url'   => ['nullable', 'url', 'max:255'],
            'since_year'  => ['nullable', 'string', 'max:10'],
            'is_active'   => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'The title field is required.',
            'title.max'            => 'The title may not be greater than 200 characters.',
            'description.required' => 'The description field is required.',
            'description.max'      => 'The description may not be greater than 5000 characters.',
            'image.image'          => 'The file must be an image.',
            'image.mimes'          => 'The image must be jpg, jpeg, png, or webp.',
            'image.max'            => 'The image may not be greater than 3MB.',
            'video_url.url'        => 'The video URL must be a valid URL.',
        ];
    }
}
