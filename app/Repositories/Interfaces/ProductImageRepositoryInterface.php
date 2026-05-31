<?php

namespace App\Repositories\Interfaces;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Eloquent\Collection;

interface ProductImageRepositoryInterface
{
    public function getByProduct(string $productId): Collection;
    public function findById(string $id): ProductImage;
    public function store(Product $product, array $paths): void;
    public function delete(string $id): void;
    public function setPrimary(string $id): void;
    public function updateSortOrder(array $order): void;
}
