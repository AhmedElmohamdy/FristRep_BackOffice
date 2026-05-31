<?php

namespace App\Repositories\Interfaces;

use App\Models\Category;
use Illuminate\Pagination\LengthAwarePaginator;

interface CategoryRepositoryInterface
{
    public function getAll(bool $archived, ?string $search): LengthAwarePaginator;
    public function findById(string $id): Category;
    public function create(array $data): Category;
    public function update(string $id, array $data): Category;
    public function archive(string $id): void;
    public function restore(string $id): void;
}
