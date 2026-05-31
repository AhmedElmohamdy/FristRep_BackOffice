<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CloudinaryService
{
    protected string $cloudName;
    protected string $apiKey;
    protected string $apiSecret;
    protected string $uploadPreset;

    public function __construct()
    {
        $this->cloudName    = config('cloudinary.cloud_name');
        $this->apiKey       = config('cloudinary.api_key');
        $this->apiSecret    = config('cloudinary.api_secret');
        $this->uploadPreset = config('cloudinary.upload_preset', 'store_preset');
    }

    // ─── Upload via stream ───────────────────────
    public function upload(UploadedFile $file, string $folder = 'store'): string
    {
        $stream = fopen($file->getRealPath(), 'r');

        $response = Http::timeout(30)
            ->attach('file', $stream, $file->getClientOriginalName())
            ->post("https://api.cloudinary.com/v1_1/{$this->cloudName}/image/upload", [
                'upload_preset' => $this->uploadPreset,
                'folder'        => $folder,
                'quality'       => 'auto',
                'fetch_format'  => 'auto',
            ]);

        if (is_resource($stream)) {
            fclose($stream);
        }

        if ($response->successful()) {
            return $response->json('secure_url');
        }

        throw new \Exception('Cloudinary upload failed: ' . $response->body());
    }

    // ─── Upload multiple images concurrently ─────
    public function uploadMany(array $files, string $folder = 'store'): array
    {
        $urls = [];

        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $urls[] = $this->upload($file, $folder);
            }
        }

        return $urls;
    }

    // ─── Delete ──────────────────────────────────
    public function delete(string $url): void
    {
        try {
            $publicId = $this->extractPublicId($url);
            if (!$publicId) return;

            $timestamp = time();
            $signature = $this->generateSignature([
                'public_id' => $publicId,
                'timestamp' => $timestamp,
            ]);

            Http::timeout(10)
                ->post("https://api.cloudinary.com/v1_1/{$this->cloudName}/image/destroy", [
                    'public_id' => $publicId,
                    'api_key'   => $this->apiKey,
                    'timestamp' => $timestamp,
                    'signature' => $signature,
                ]);

        } catch (\Exception $e) {
            Log::error('Cloudinary delete error: ' . $e->getMessage());
        }
    }

    private function generateSignature(array $params): string
    {
        ksort($params);
        $parts = [];
        foreach ($params as $key => $value) {
            $parts[] = "{$key}={$value}";
        }
        return sha1(implode('&', $parts) . $this->apiSecret);
    }

    private function extractPublicId(string $url): ?string
    {
        preg_match('/upload\/(?:v\d+\/)?(.+)\.\w+$/', $url, $matches);
        return $matches[1] ?? null;
    }
    // ─── Upload from file path (for queue jobs) ──
public function uploadFromPath(string $path, string $folder = 'store'): string
{
    $stream = fopen($path, 'r');

    $response = Http::timeout(60)
        ->attach('file', $stream, basename($path))
        ->post("https://api.cloudinary.com/v1_1/{$this->cloudName}/image/upload", [
            'upload_preset' => $this->uploadPreset,
            'folder'        => $folder,
            'quality'       => 'auto',
            'fetch_format'  => 'auto',
        ]);

    if (is_resource($stream)) {
        fclose($stream);
    }

    if ($response->successful()) {
        return $response->json('secure_url');
    }

    throw new \Exception('Cloudinary upload failed: ' . $response->body());
}
}
