<?php

namespace App\Repositories\Interfaces;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function getAll(bool $archived, ?string $search, ?string $categoryId): LengthAwarePaginator;
    public function findById(string $id): Product;
    public function create(array $data): Product;
    public function update(string $id, array $data): Product;
    public function archive(string $id): void;
    public function restore(string $id): void;
    public function addImages(Product $product, array $imagePaths): void;
    public function deleteImages(array $imageIds): void;
}
