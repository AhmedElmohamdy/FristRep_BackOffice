<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\ProductImage;
use App\Services\CloudinaryService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\UploadedFile;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UploadImagesToCloudinary implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 120;

    public function __construct(
        public string $productId,
        public array  $filePaths,   // temp file paths
        public string $folder,
        public int    $existingCount,
    ) {}

    public function handle(CloudinaryService $cloudinary): void
    {
        foreach ($this->filePaths as $index => $path) {
            try {
                if (!file_exists($path)) {
                    Log::warning("Temp file not found: {$path}");
                    continue;
                }

                // Upload to Cloudinary
                $url = $cloudinary->uploadFromPath($path, $this->folder);

                // Save to DB
                ProductImage::create([
                    'id'         => Str::uuid()->toString(),
                    'product_id' => $this->productId,
                    'image'      => $url,
                    'is_primary' => $this->existingCount === 0 && $index === 0,
                    'sort_order' => $this->existingCount + $index,
                ]);

                // Clean up temp file
                @unlink($path);

            } catch (\Exception $e) {
                Log::error("Failed to upload image: " . $e->getMessage());
            }
        }
    }
}
