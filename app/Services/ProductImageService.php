<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use App\Repositories\Interfaces\ProductImageRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProductImageService
{
    public function __construct(
        protected ProductImageRepositoryInterface $productImageRepository,
        protected CloudinaryService               $cloudinary,
    ) {}

    public function getImages(string $productId): Collection
    {
        return $this->productImageRepository->getByProduct($productId);
    }

    public function uploadImages(Product $product, array $images): void
    {
        $existingCount = $product->images()->count();

        foreach ($images as $index => $image) {
            if (!$image instanceof UploadedFile) continue;

            try {
                // ─── Upload directly from getRealPath ──
                $url = $this->cloudinary->upload($image, 'store/products');

                Log::info('Product image uploaded', ['url' => $url]);

                // ─── Save to DB ────────────────────────
                DB::table('product_images')->insert([
                    'id'         => Str::uuid()->toString(),
                    'product_id' => $product->id,
                    'image'      => $url,
                    'is_primary' => $existingCount === 0 && $index === 0,
                    'sort_order' => $existingCount + $index,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $existingCount++;

            } catch (\Exception $e) {
                Log::error('Product image upload failed: ' . $e->getMessage());
            }
        }
    }

    public function deleteImage(string $id): void
    {
        $image = $this->productImageRepository->findById($id);

        if ($image->image) {
            $this->cloudinary->delete($image->image);
        }

        $wasPrimary = $image->is_primary;
        $productId  = $image->product_id;

        $this->productImageRepository->delete($id);

        // ─── Set next image as primary ─────────────
        if ($wasPrimary) {
            $next = ProductImage::where('product_id', $productId)
                ->orderBy('sort_order')
                ->first();

            if ($next) {
                $this->productImageRepository->setPrimary($next->id);
            }
        }
    }

    public function setPrimary(string $id): void
    {
        $this->productImageRepository->setPrimary($id);
    }

    public function updateSortOrder(array $order): void
    {
        $this->productImageRepository->updateSortOrder($order);
    }
}
