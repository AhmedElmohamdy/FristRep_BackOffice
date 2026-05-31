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

    public int $tries   = 3;
    public int $timeout = 60;

    public function __construct(
        public string  $table,       // 'categories', 'sliders', etc.
        public string  $id,          // record id
        public string  $column,      // 'image', 'logo', etc.
        public string  $tempPath,    // temp file path
        public string  $folder,      // cloudinary folder
        public ?string $oldUrl,      // old cloudinary url to delete
    ) {}

    public function handle(CloudinaryService $cloudinary): void
    {
        try {
            if (!file_exists($this->tempPath)) {
                Log::warning("Temp file not found: {$this->tempPath}");
                return;
            }

            // ─── Delete old image ──────────────────
            if ($this->oldUrl) {
                $cloudinary->delete($this->oldUrl);
            }

            // ─── Upload new image ──────────────────
            $url = $cloudinary->uploadFromPath($this->tempPath, $this->folder);

            // ─── Update DB ─────────────────────────
            DB::table($this->table)
                ->where('id', $this->id)
                ->update([$this->column => $url]);

            // ─── Clean up temp file ────────────────
            @unlink($this->tempPath);

            // ─── Clear settings cache if needed ───
            if ($this->table === 'settings') {
                \App\Models\Setting::clearCache();
            }

        } catch (\Exception $e) {
            Log::error("UploadSingleImageToCloudinary failed: " . $e->getMessage());
        }
    }
}
