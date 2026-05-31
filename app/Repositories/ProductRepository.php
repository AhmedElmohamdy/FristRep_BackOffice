<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\ProductImage;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryInterface
{
    public function getAll(bool $archived = false, ?string $search = null, ?string $categoryId = null): LengthAwarePaginator
    {
        $query = Product::with(['category', 'primaryImage']);

        if ($archived) {
            $query->onlyTrashed();
        }

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        return $query->latest()->paginate(10);
    }

    public function findById(string $id): Product
    {
        return Product::with(['category', 'images'])
            ->withTrashed()
            ->findOrFail($id);
    }

    public function create(array $data): Product
    {
        return Product::create([
            'category_id' => $data['category_id'],
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'price'       => $data['price'],
            'stock'       => $data['stock'],
            'is_active'   => $data['is_active'] ?? true,
        ]);
    }

    public function update(string $id, array $data): Product
    {
        $product = $this->findById($id);

        $product->update([
            'category_id' => $data['category_id'],
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'price'       => $data['price'],
            'stock'       => $data['stock'],
            'is_active'   => $data['is_active'] ?? true,
        ]);

        return $product;
    }

    public function archive(string $id): void
    {
        $this->findById($id)->delete();
    }

    public function restore(string $id): void
    {
        Product::onlyTrashed()->findOrFail($id)->restore();
    }

    public function addImages(Product $product, array $imagePaths): void
    {
        $isFirst = $product->images()->count() === 0;

        foreach ($imagePaths as $index => $path) {
            ProductImage::create([
                'product_id' => $product->id,
                'image'      => $path,
                'is_primary' => $isFirst && $index === 0,
                'sort_order' => $product->images()->count() + $index,
            ]);
        }
    }

    public function deleteImages(array $imageIds): void
    {
        ProductImage::whereIn('id', $imageIds)->delete();
    }
}
