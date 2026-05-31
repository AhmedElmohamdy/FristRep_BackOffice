<?php

namespace App\Services;

use App\Models\Setting;
use App\Repositories\Interfaces\SettingRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SettingService
{
    public function __construct(
        protected SettingRepositoryInterface $settingRepository,
        protected CloudinaryService $cloudinary,
    ) {
    }

    public function getSetting(): Setting
    {
        return $this->settingRepository->get();
    }

    public function updateSetting(array $data): Setting
    {
        $setting = $this->settingRepository->get();

        // ─── Logo ─────────────────────────────────
        if (isset($data['logo']) && $data['logo'] instanceof UploadedFile) {
            if ($setting->logo) {
                $this->cloudinary->delete($setting->logo);
            }
            $data['logo'] = $this->cloudinary->upload($data['logo'], 'store/settings');
        } else {
            unset($data['logo']);
        }

        // ─── Favicon ──────────────────────────────
        if (isset($data['favicon']) && $data['favicon'] instanceof UploadedFile) {
            if ($setting->favicon) {
                $this->cloudinary->delete($setting->favicon);
            }
            $data['favicon'] = $this->cloudinary->upload($data['favicon'], 'store/settings');
        } else {
            unset($data['favicon']);
        }

        // ─── About Image ──────────────────────────
        if (isset($data['about_image']) && $data['about_image'] instanceof UploadedFile) {
            if ($setting->about_image) {
                $this->cloudinary->delete($setting->about_image);
            }
            $data['about_image'] = $this->cloudinary->upload($data['about_image'], 'store/settings');
        } else {
            unset($data['about_image']);
        }

        $setting->update($data);

        Setting::clearCache();

        return $setting->fresh();
    }

}
