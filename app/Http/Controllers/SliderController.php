<?php

namespace App\Http\Controllers;

use App\Http\Requests\Slider\StoreSliderRequest;
use App\Http\Requests\Slider\UpdateSliderRequest;
use App\Services\SliderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SliderController extends Controller
{
    public function __construct(
        protected SliderService $sliderService
    ) {}

    public function index(): View
    {
        $sliders = $this->sliderService->getSliders(
            archived: request()->input('Archived') == 'true'
        );

        return view('Sliders.Index', compact('sliders'));
    }

    public function create(): View
    {
        return view('Sliders.Create');
    }

    public function store(StoreSliderRequest $request): RedirectResponse
    {
        $this->sliderService->createSlider($request->validated());

        return redirect()
            ->route('sliders.index')
            ->with('success', 'Slider created successfully!');
    }

    public function edit(string $id): View
    {
        $slider = $this->sliderService->findSlider($id);

        return view('Sliders.Edit', compact('slider'));
    }

    public function update(UpdateSliderRequest $request, string $id): RedirectResponse
    {
        $this->sliderService->updateSlider($id, $request->validated());

        return redirect()
            ->route('sliders.index')
            ->with('success', 'Slider updated successfully!');
    }

    public function archive(string $id): RedirectResponse
    {
        $this->sliderService->archiveSlider($id);

        return redirect()
            ->route('sliders.index')
            ->with('success', 'Slider archived successfully!');
    }

    public function restore(string $id): RedirectResponse
    {
        $this->sliderService->restoreSlider($id);

        return redirect()
            ->route('sliders.index', ['Archived' => 'true'])
            ->with('success', 'Slider restored successfully!');
    }
}
