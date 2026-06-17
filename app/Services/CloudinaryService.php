<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class CloudinaryService
{
    protected string $cloudName;
    protected string $apiKey;
    protected string $apiSecret;
    protected string $uploadPreset;

    public function __construct()
    {
        $this->cloudName = config('cloudinary.cloud_name');
        $this->apiKey = config('cloudinary.api_key');
        $this->apiSecret = config('cloudinary.api_secret');
        $this->uploadPreset = config('cloudinary.upload_preset', 'store_preset');
    }

    // ─── Upload UploadedFile ──────────────────────
    public function upload(UploadedFile $file, string $folder = 'store'): string
    {
        // ─── Use getRealPath() directly ───────────────
        // The file is already in PHP's temp directory
        $realPath = $file->getRealPath();

        if (!$realPath || !file_exists($realPath)) {
            throw new \Exception("Uploaded file not accessible: {$realPath}");
        }

        if (filesize($realPath) === 0) {
            throw new \Exception("Uploaded file is empty");
        }

        return $this->uploadFromPath(
            $realPath,
            $folder,
            $file->getMimeType(),
            $file->getClientOriginalName()
        );
    }

    // ─── Upload from path (for Queue jobs) ───────
    public function uploadFromPath(
        string $path,
        string $folder = 'store',
        ?string $mimeType = null,
        ?string $filename = null
    ): string {
        // ─── Normalize path for Windows ───────────
        $path = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);

        if (!file_exists($path)) {
            throw new \Exception("File not found: {$path}");
        }

        if (filesize($path) === 0) {
            throw new \Exception("File is empty: {$path}");
        }

        $mimeType = $mimeType ?? mime_content_type($path);
        $filename = $filename ?? basename($path);

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.cloudinary.com/v1_1/{$this->cloudName}/image/upload",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'file' => new \CURLFile($path, $mimeType, $filename),
                'upload_preset' => $this->uploadPreset,
                'folder' => $folder,
            ],
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => false, // ← needed for XAMPP localhost
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($curl);
        $error = curl_error($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($error) {
            throw new \Exception("cURL error: {$error}");
        }

        $data = json_decode($response, true);

        if (isset($data['error'])) {
            throw new \Exception("Cloudinary upload failed: " . json_encode($data['error']));
        }

        if (!isset($data['secure_url'])) {
            throw new \Exception("No secure_url in response. HTTP {$httpCode}: {$response}");
        }

        return $data['secure_url'];
    }

    // ─── Upload multiple files ────────────────────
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

    // ─── Delete by URL ────────────────────────────
    public function delete(string $url): void
    {
        try {
            $publicId = $this->extractPublicId($url);
            if (!$publicId)
                return;

            $timestamp = time();
            $signature = $this->generateSignature([
                'public_id' => $publicId,
                'timestamp' => $timestamp,
            ]);

            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_URL => "https://api.cloudinary.com/v1_1/{$this->cloudName}/image/destroy",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => [
                    'public_id' => $publicId,
                    'api_key' => $this->apiKey,
                    'timestamp' => $timestamp,
                    'signature' => $signature,
                ],
                CURLOPT_TIMEOUT => 30,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
            ]);

            $response = curl_exec($curl);
            $error = curl_error($curl);
            curl_close($curl);

            if ($error) {
                Log::error("Cloudinary delete cURL error: {$error}");
            }

        } catch (\Exception $e) {
            Log::error('Cloudinary delete error: ' . $e->getMessage());
        }
    }

    // ─── Helpers ──────────────────────────────────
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
}
