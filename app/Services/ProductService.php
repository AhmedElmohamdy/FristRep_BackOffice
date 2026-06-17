<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductService
{
    public function __construct(
        protected ProductRepositoryInterface $productRepository,
        protected ProductImageService        $productImageService,
        protected CloudinaryService          $cloudinary,
    ) {}

    public function getProducts(
        bool    $archived   = false,
        ?string $search     = null,
        ?string $categoryId = null,
    ): LengthAwarePaginator {
        return $this->productRepository->getAll(
            archived:   $archived,
            search:     $search,
            categoryId: $categoryId,
        );
    }

    public function getCategories(): Collection
    {
        return Category::where('is_active', true)->orderBy('name')->get();
    }

    public function createProduct(array $data, array $images = []): Product
    {
        $product = $this->productRepository->create($data);

        if (!empty($images)) {
            $this->productImageService->uploadImages($product, $images);
        }

        return $product->load('images');
    }

    public function findProduct(string $id): Product
    {
        return $this->productRepository->findById($id);
    }

    public function updateProduct(Product $product, array $data, array $newImages = []): Product
    {
        // ─── Direct DB update to avoid repository issues ─
        DB::table('products')
            ->where('id', $product->id)
            ->update(array_merge($data, ['updated_at' => now()]));

        $product->fill($data);

        if (!empty($newImages)) {
            $this->productImageService->uploadImages($product, $newImages);
        }

        return $product->load('images');
    }

    public function archiveProduct(string $id): void
    {
        $this->productRepository->archive($id);
    }

    public function restoreProduct(string $id): void
    {
        $this->productRepository->restore($id);
    }
}
