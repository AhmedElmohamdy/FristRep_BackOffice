<?php

namespace App\Repositories;

use App\Models\Setting;
use App\Repositories\Interfaces\SettingRepositoryInterface;

class SettingRepository implements SettingRepositoryInterface
{
    public function get(): Setting
    {
        return Setting::firstOrCreate([]);
    }

    public function update(array $data): Setting
    {
        $setting = $this->get();
        $setting->update($data);

        // Clear cache right after update
        Setting::clearCache();

        return $setting->fresh();
    }
}
