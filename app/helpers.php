<?php

if (!function_exists('mediaUrl')) {
    function mediaUrl(?string $path, string $default = ''): string
    {
        if (!$path) {
            return $default ?: asset('assets/img/placeholder.jpg');
        }

        // ─── Cloudinary or any external URL ───────
        if (str_starts_with($path, 'http')) {
            return $path;
        }

        // ─── Old local storage path ────────────────
        return \Illuminate\Support\Facades\Storage::url($path);
    }
}
