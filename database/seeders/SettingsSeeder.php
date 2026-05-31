<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate([], [
            'app_name'             => 'My Store',
            'logo'                 => null,
            'favicon'              => null,
            'phone'                => '+1 234 567 890',
            'whatsapp'             => '',
            'email'                => 'info@mystore.com',
            'address'              => '123 Store Street, City, Country',
            'facebook_url'         => '#',
            'instagram_url'        => '#',
            'tiktok_url'           => '#',
            'twitter_url'          => '#',
            'linkedin_url'         => '#',
            'youtube_url'          => '#',
            'about_us'             => 'We are committed to delivering high-quality products.',
            'since_year'           => '2020',
            'about_image'          => null,
            'about_video_url'      => null,
            'meta_title'           => 'My Store — Shop Online',
            'meta_description'     => 'Best online store for quality products.',
            'meta_keywords'        => 'shop, store, online shopping',
            'shipping_fee'         => 0,
            'free_shipping_above'  => 50,
            'vodafone_cash_number' => '',
            'vodafone_cash_name'   => '',
            'footer_text'          => 'Your one-stop shop for everything you need.',
            'copyright_text'       => '© ' . date('Y') . ' My Store. All rights reserved.',
        ]);
    }
}
