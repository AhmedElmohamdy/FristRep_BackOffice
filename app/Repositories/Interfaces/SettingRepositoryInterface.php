<?php

namespace App\Repositories\Interfaces;

use App\Models\Setting;

interface SettingRepositoryInterface
{
    public function get(): Setting;
    public function update(array $data): Setting;
}
