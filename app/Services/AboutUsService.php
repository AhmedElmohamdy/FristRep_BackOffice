<?php

namespace App\Services;

use App\Models\AboutUs;
use App\Repositories\Interfaces\AboutUsRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class AboutUsService
{
    public function __construct(
        protected AboutUsRepositoryInterface $aboutUsRepository,
        protected CloudinaryService $cloudinary,
    ) {
    }

    public function getAll(bool $archived = false): LengthAwarePaginator
    {
        return $this->aboutUsRepository->getAll($archived);
    }

    public function findAboutUs(string $id): AboutUs
    {
        return $this->aboutUsRepository->findById($id);
    }

    public function createAboutUs(array $data): AboutUs
    {
        if (isset($data['image'])) {
            $data['image'] = $this->uploadImage($data['image']);
        }

        return $this->aboutUsRepository->create($data);
    }

    public function update(AboutUs $about, array $data): AboutUs
    {
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            if ($about->image) {
                $this->cloudinary->delete($about->image);
            }

            $data['image'] = $this->cloudinary->upload(
                $data['image'],
                'store/about'
            );
        } else {
            unset($data['image']);
        }

        return $this->aboutUsRepository->update($about, $data);
    }

    public function archiveAboutUs(string $id): void
    {
        $this->aboutUsRepository->archive($id);
    }

    public function restoreAboutUs(string $id): void
    {
        $this->aboutUsRepository->restore($id);
    }

    // ─── Private Helpers ───────────────────────────────────────

    private function uploadImage(UploadedFile $image): string
    {
        $filename = uniqid() . '_' . time() . '.' . $image->getClientOriginalExtension();

        $image->storeAs('Uploads/About', $filename, 'public');

        return 'Uploads/About/' . $filename;
    }
}
