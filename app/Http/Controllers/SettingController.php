<?php

namespace App\Http\Controllers;

use App\Http\Requests\Setting\UpdateSettingRequest;
use App\Services\SettingService;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(
        protected SettingService $settingService
    ) {
    }

    public function index(): View
    {
        $setting = $this->settingService->getSetting();
        return view('Settings.Index', compact('setting'));
    }

    public function update(UpdateSettingRequest $request): RedirectResponse
    {
        $this->settingService->updateSetting($request->validated());

        // Double clear — make absolutely sure
        Setting::clearCache();

        return redirect()
            ->route('settings.index')
            ->with('success', 'Settings saved successfully!');
    }
}
