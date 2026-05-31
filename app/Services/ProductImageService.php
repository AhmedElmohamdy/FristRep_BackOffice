<?php

namespace App\Services;

use App\Jobs\UploadImagesToCloudinary;
use App\Models\Product;
use App\Models\ProductImage;
use App\Repositories\Interfaces\ProductImageRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;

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
        $tempPaths     = [];
        $existingCount = $product->images()->count();

        foreach ($images as $image) {
            if ($image instanceof UploadedFile) {
                // ─── Save to temp storage ──────────
                $tempPath = $image->store('temp/uploads', 'local');
                $fullPath = storage_path('app/' . $tempPath);
                $tempPaths[] = $fullPath;
            }
        }

        if (!empty($tempPaths)) {
            // ─── Dispatch to queue (background) ───
            UploadImagesToCloudinary::dispatch(
                $product->id,
                $tempPaths,
                'store/products',
                $existingCount,
            );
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
