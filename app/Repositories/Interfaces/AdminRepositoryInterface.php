<?php

namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface AdminRepositoryInterface
{
    public function getAll(bool $archived, ?string $search): LengthAwarePaginator;
    public function findById(string $id): User;
    public function create(array $data): User;
    public function update(string $id, array $data): User;
    public function archive(string $id): void;
    public function restore(string $id): void;
}
