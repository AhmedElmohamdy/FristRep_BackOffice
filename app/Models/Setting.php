<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'app_name', 'logo', 'favicon',
        'phone', 'whatsapp', 'email', 'address',
        'facebook_url', 'instagram_url', 'tiktok_url',
        'twitter_url', 'linkedin_url', 'youtube_url',
        'about_us', 'since_year', 'about_image', 'about_video_url',
        'meta_title', 'meta_description', 'meta_keywords',
        'shipping_fee', 'free_shipping_above',
        'vodafone_cash_number', 'vodafone_cash_name',
        'footer_text', 'copyright_text',
    ];

    protected $casts = [
        'shipping_fee'        => 'decimal:2',
        'free_shipping_above' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        // Clear cache every time model is saved or deleted
        static::saved(fn()   => static::clearCache());
        static::deleted(fn() => static::clearCache());
    }

    // ─── Instance — always fresh after save ────────────
    public static function instance(): self
    {
        // Use short TTL (60 seconds) instead of forever
        // So even if clearCache fails, it refreshes soon
        return Cache::remember('app_settings', 60, function () {
            return static::firstOrCreate([]);
        });
    }

    public static function get(string $key, $default = null): mixed
    {
        return static::instance()->{$key} ?? $default;
    }

    public static function clearCache(): void
    {
        Cache::forget('app_settings');
    }
}
