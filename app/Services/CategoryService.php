<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CategoryService
{
    public function __construct(
        protected CategoryRepositoryInterface $categoryRepository,
        protected CloudinaryService $cloudinary,
    ) {}

    public function getCategories(bool $archived = false, ?string $search = null): LengthAwarePaginator
    {
        return $this->categoryRepository->getAll(
            archived: $archived,
            search:   $search,
        );
    }

    public function createCategory(array $data): Category
    {
        $imageFile = null;

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $imageFile = $data['image'];
            unset($data['image']);
        }

        // ─── Create record ────────────────────────
        $category = $this->categoryRepository->create($data);

        // ─── Upload image directly ────────────────
        if ($imageFile) {
            try {
                $url = $this->cloudinary->upload($imageFile, 'store/categories');

                Log::info('Category image uploaded', ['url' => $url]);

                // ─── Direct DB update (no repository) ─
                DB::table('categories')
                    ->where('id', $category->id)
                    ->update(['image' => $url]);

                $category->image = $url;

            } catch (\Exception $e) {
                Log::error('Category upload failed: ' . $e->getMessage());
            }
        }

        return $category;
    }

    public function findCategory(string $id): Category
    {
        return $this->categoryRepository->findById($id);
    }

    public function updateCategory(Category $category, array $data): Category
    {
        $imageFile = null;

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $imageFile = $data['image'];
        }
        unset($data['image']); // always remove from data

        // ─── Update other fields ──────────────────
        // Direct DB update to avoid repository findOrFail issues
        DB::table('categories')
            ->where('id', $category->id)
            ->update(array_merge($data, ['updated_at' => now()]));

        $category->fill($data);

        // ─── Upload image ─────────────────────────
        if ($imageFile) {
            try {
                if ($category->image) {
                    $this->cloudinary->delete($category->image);
                }

                $url = $this->cloudinary->upload($imageFile, 'store/categories');

                Log::info('Category image updated', ['url' => $url]);

                DB::table('categories')
                    ->where('id', $category->id)
                    ->update(['image' => $url]);

                $category->image = $url;

            } catch (\Exception $e) {
                Log::error('Category image update failed: ' . $e->getMessage());
            }
        }

        return $category;
    }

    public function archiveCategory(string $id): void
    {
        $this->categoryRepository->archive($id);
    }

    public function restoreCategory(string $id): void
    {
        $this->categoryRepository->restore($id);
    }
}
