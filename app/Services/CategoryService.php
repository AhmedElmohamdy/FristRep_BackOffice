<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class CategoryService
{
    public function __construct(
        protected CategoryRepositoryInterface $categoryRepository,
        protected CloudinaryService $cloudinary,

    ) {
    }

    public function getCategories(bool $archived = false, ?string $search = null): LengthAwarePaginator
    {
        return $this->categoryRepository->getAll(
            archived: $archived,
            search: $search
        );
    }

    public function createCategory(array $data): Category
    {
        $tempPath = null;

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            // ─── Save temp first ──────────────────────
            $stored = $data['image']->store('temp/uploads', 'local');
            $tempPath = storage_path('app/' . $stored);
            unset($data['image']); // don't save path in DB yet
        }

        $category = $this->categoryRepository->create($data);

        // ─── Dispatch upload job ──────────────────────
        if ($tempPath) {
            UploadSingleImageToCloudinary::dispatch(
                'categories',
                $category->id,
                'image',
                $tempPath,
                'store/categories',
                null,
            );
        }

        return $category;
    }
    public function findCategory(string $id): Category
    {
        return $this->categoryRepository->findById($id);
    }

    public function updateCategory(Category $category, array $data): Category
    {
        $tempPath = null;
        $oldUrl = null;

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $stored = $data['image']->store('temp/uploads', 'local');
            $tempPath = storage_path('app/' . $stored);
            $oldUrl = $category->image;
            unset($data['image']);
        } else {
            unset($data['image']);
        }

        $category = $this->categoryRepository->update($category, $data);

        if ($tempPath) {
            UploadSingleImageToCloudinary::dispatch(
                'categories',
                $category->id,
                'image',
                $tempPath,
                'store/categories',
                $oldUrl,
            );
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
