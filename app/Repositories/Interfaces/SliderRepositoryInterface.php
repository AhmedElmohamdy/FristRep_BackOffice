<?php

namespace App\Repositories\Interfaces;

use App\Models\Slider;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface SliderRepositoryInterface
{
    public function getAll(bool $archived): LengthAwarePaginator;
    public function getActive(): Collection;
    public function findById(string $id): Slider;
    public function create(array $data): Slider;
    public function update(string $id, array $data): Slider;
    public function archive(string $id): void;
    public function restore(string $id): void;
}
