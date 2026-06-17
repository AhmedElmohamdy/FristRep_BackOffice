<?php

namespace App\Jobs;

use App\Services\CloudinaryService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UploadSingleImageToCloudinary implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 60;

    public function __construct(
        public string $table,       // 'categories', 'sliders', etc.
        public string $id,          // record id
        public string $column,      // 'image', 'logo', etc.
        public string $tempPath,    // temp file path
        public string $folder,      // cloudinary folder
        public ?string $oldUrl,      // old cloudinary url to delete
    ) {
    }

    public function handle(CloudinaryService $cloudinary): void
    {
        Log::info('Job started', [
            'table' => $this->table,
            'id' => $this->id,
            'tempPath' => $this->tempPath,
            'folder' => $this->folder,
        ]);

        try {
            $normalizedPath = str_replace(
                ['/', '\\'],
                DIRECTORY_SEPARATOR,
                $this->tempPath
            );

            Log::info('Normalized path', [
                'path' => $normalizedPath,
                'exists' => file_exists($normalizedPath),
                'size' => file_exists($normalizedPath) ? filesize($normalizedPath) : 0,
            ]);

            if (!file_exists($normalizedPath)) {
                Log::warning("Temp file not found: {$normalizedPath}");
                return;
            }

            if ($this->oldUrl) {
                $cloudinary->delete($this->oldUrl);
            }

            $url = $cloudinary->uploadFromPath($normalizedPath, $this->folder);

            Log::info('Uploaded to Cloudinary', ['url' => $url]);

            DB::table($this->table)
                ->where('id', $this->id)
                ->update([$this->column => $url]);

            if ($this->table === 'settings') {
                \App\Models\Setting::clearCache();
            }

            @unlink($normalizedPath);

            Log::info("Job completed successfully: {$url}");

        } catch (\Exception $e) {
            Log::error('Upload job failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}
