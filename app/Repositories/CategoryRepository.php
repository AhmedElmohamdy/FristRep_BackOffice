<?php

namespace App\Repositories;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function getAll(bool $archived = false, ?string $search = null): LengthAwarePaginator
    {
        $query = Category::query();

        if ($archived) {
            $query->onlyTrashed();
        }

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        return $query->latest()->paginate(10);
    }

    public function findById(string $id): Category
    {
        return Category::withTrashed()->findOrFail($id);
    }

    public function create(array $data): Category
    {
        return Category::create([
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'image'       => $data['image'] ?? null,
            'is_active'   => $data['is_active'] ?? true,
        ]);
    }

    public function update(string $id, array $data): Category
    {
        $category = $this->findById($id);

        $category->update([
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'image'       => $data['image'] ?? $category->image,
            'is_active'   => $data['is_active'] ?? true,
        ]);

        return $category;
    }

    public function archive(string $id): void
    {
        $this->findById($id)->delete();
    }

    public function restore(string $id): void
    {
        Category::onlyTrashed()->findOrFail($id)->restore();
    }
}
