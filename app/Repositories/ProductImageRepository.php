<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\ProductImage;
use App\Repositories\Interfaces\ProductImageRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ProductImageRepository implements ProductImageRepositoryInterface
{
    public function getByProduct(string $productId): Collection
    {
        return ProductImage::where('product_id', $productId)
            ->orderBy('sort_order')
            ->get();
    }

    public function findById(string $id): ProductImage
    {
        return ProductImage::findOrFail($id);
    }

    public function store(Product $product, array $urls): void
    {
        $existingCount = $product->images()->count();
        $startOrder = $product->images()->max('sort_order') + 1;

         foreach ($urls as $index => $url) {
        ProductImage::create([
            'id'         => \Illuminate\Support\Str::uuid()->toString(),
            'product_id' => $product->id,
            'image'      => $url,           // ← Cloudinary URL
            'is_primary' => $existingCount === 0 && $index === 0,
            'sort_order' => $existingCount + $index,
        ]);
    }
    }

    public function delete(string $id): void
    {
        ProductImage::findOrFail($id)->delete();
    }

    public function setPrimary(string $id): void
    {
        $image = ProductImage::findOrFail($id);

        // Remove primary from all images of this product
        ProductImage::where('product_id', $image->product_id)
            ->update(['is_primary' => false]);

        // Set new primary
        $image->update(['is_primary' => true]);
    }

    public function updateSortOrder(array $order): void
    {
        foreach ($order as $index => $id) {
            ProductImage::where('id', $id)->update(['sort_order' => $index]);
        }
    }
}
