<?php

namespace App\Repositories\Interfaces;

use App\Models\AboutUs;
use Illuminate\Pagination\LengthAwarePaginator;

interface AboutUsRepositoryInterface
{
    public function getAll(bool $archived): LengthAwarePaginator;
    public function findById(string $id): AboutUs;
    public function create(array $data): AboutUs;
    public function update(string $id, array $data): AboutUs;
    public function archive(string $id): void;
    public function restore(string $id): void;
}
