<?php

namespace App\Services;

use App\Models\Slider;
use App\Repositories\Interfaces\SliderRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class SliderService
{
    public function __construct(
        protected SliderRepositoryInterface $sliderRepository,
        protected CloudinaryService $cloudinary,
    ) {
    }

    public function getSliders(bool $archived = false): LengthAwarePaginator
    {
        return $this->sliderRepository->getAll($archived);
    }

    public function getActiveSliders(): Collection
    {
        return $this->sliderRepository->getActive();
    }

    public function findSlider(string $id): Slider
    {
        return $this->sliderRepository->findById($id);
    }

    public function createSlider(array $data): Slider
    {
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $data['image'] = $this->cloudinary->upload(
                $data['image'],
                'store/sliders'
            );
        }

        return $this->sliderRepository->create($data);
    }

    public function updateSlider(Slider $slider, array $data): Slider
    {
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            if ($slider->image) {
                $this->cloudinary->delete($slider->image);
            }

            $data['image'] = $this->cloudinary->upload(
                $data['image'],
                'store/sliders'
            );
        } else {
            unset($data['image']);
        }

        return $this->sliderRepository->update($slider, $data);
    }

    public function archiveSlider(string $id): void
    {
        $this->sliderRepository->archive($id);
    }

    public function restoreSlider(string $id): void
    {
        $this->sliderRepository->restore($id);
    }

}
