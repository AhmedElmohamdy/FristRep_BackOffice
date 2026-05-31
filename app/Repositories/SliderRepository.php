<?php

namespace App\Repositories;

use App\Models\Slider;
use App\Repositories\Interfaces\SliderRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class SliderRepository implements SliderRepositoryInterface
{
    public function getAll(bool $archived = false): LengthAwarePaginator
    {
        $query = Slider::query();

        if ($archived) {
            $query->onlyTrashed();
        }

        return $query->orderBy('sort_order')->paginate(10);
    }

    public function getActive(): Collection
    {
        return Slider::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function findById(string $id): Slider
    {
        return Slider::withTrashed()->findOrFail($id);
    }

    public function create(array $data): Slider
    {
        return Slider::create([
            'title'       => $data['title'] ?? null,
            'subtitle'    => $data['subtitle'] ?? null,
            'button_text' => $data['button_text'] ?? null,
            'button_url'  => $data['button_url'] ?? null,
            'image'       => $data['image'],
            'sort_order'  => $data['sort_order'] ?? 0,
            'is_active'   => $data['is_active'] ?? true,
        ]);
    }

    public function update(string $id, array $data): Slider
    {
        $slider = $this->findById($id);

        $slider->update([
            'title'       => $data['title'] ?? null,
            'subtitle'    => $data['subtitle'] ?? null,
            'button_text' => $data['button_text'] ?? null,
            'button_url'  => $data['button_url'] ?? null,
            'image'       => $data['image'] ?? $slider->image,
            'sort_order'  => $data['sort_order'] ?? $slider->sort_order,
            'is_active'   => $data['is_active'] ?? true,
        ]);

        return $slider;
    }

    public function archive(string $id): void
    {
        $this->findById($id)->delete();
    }

    public function restore(string $id): void
    {
        Slider::onlyTrashed()->findOrFail($id)->restore();
    }
}
