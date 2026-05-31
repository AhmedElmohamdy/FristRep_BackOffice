<?php

namespace App\Repositories;

use App\Models\AboutUs;
use App\Repositories\Interfaces\AboutUsRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class AboutUsRepository implements AboutUsRepositoryInterface
{
    public function getAll(bool $archived = false): LengthAwarePaginator
    {
        $query = AboutUs::query();

        if ($archived) {
            $query->onlyTrashed();
        }

        return $query->latest()->paginate(10);
    }

    public function findById(string $id): AboutUs
    {
        return AboutUs::withTrashed()->findOrFail($id);
    }

    public function create(array $data): AboutUs
    {
        return AboutUs::create([
            'title'       => $data['title'],
            'description' => $data['description'],
            'image'       => $data['image'] ?? null,
            'video_url'   => $data['video_url'] ?? null,
            'since_year'  => $data['since_year'] ?? null,
            'is_active'   => $data['is_active'] ?? true,
        ]);
    }

    public function update(string $id, array $data): AboutUs
    {
        $about = $this->findById($id);

        $about->update([
            'title'       => $data['title'],
            'description' => $data['description'],
            'image'       => $data['image'] ?? $about->image,
            'video_url'   => $data['video_url'] ?? null,
            'since_year'  => $data['since_year'] ?? null,
            'is_active'   => $data['is_active'] ?? true,
        ]);

        return $about;
    }

    public function archive(string $id): void
    {
        $this->findById($id)->delete();
    }

    public function restore(string $id): void
    {
        AboutUs::onlyTrashed()->findOrFail($id)->restore();
    }
}
