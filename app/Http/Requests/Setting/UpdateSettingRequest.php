<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Branding
            'app_name'             => ['nullable', 'string', 'max:100'],
            'logo'                 => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'favicon'              => ['nullable', 'image', 'mimes:jpg,jpeg,png,ico,webp', 'max:512'],

            // Contact
            'phone'                => ['nullable', 'string', 'max:20'],
            'whatsapp'             => ['nullable', 'string', 'max:20'],
            'email'                => ['nullable', 'email', 'max:100'],
            'address'              => ['nullable', 'string', 'max:500'],

            // Social
            'facebook_url'         => ['nullable', 'url', 'max:255'],
            'instagram_url'        => ['nullable', 'url', 'max:255'],
            'tiktok_url'           => ['nullable', 'url', 'max:255'],
            'youtube_url'          => ['nullable', 'url', 'max:255'],




            // Shipping
            'shipping_fee'         => ['nullable', 'numeric', 'min:0'],
            'free_shipping_above'  => ['nullable', 'numeric', 'min:0'],

            // Payment
            'vodafone_cash_number' => ['nullable', 'string', 'max:20'],
            'vodafone_cash_name'   => ['nullable', 'string', 'max:100'],

            // Footer
            'footer_text'          => ['nullable', 'string', 'max:500'],
            'copyright_text'       => ['nullable', 'string', 'max:200'],
        ];
    }
}
