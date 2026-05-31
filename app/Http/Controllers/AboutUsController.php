<?php

namespace App\Http\Controllers;

use App\Http\Requests\AboutUs\StoreAboutUsRequest;
use App\Http\Requests\AboutUs\UpdateAboutUsRequest;
use App\Services\AboutUsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AboutUsController extends Controller
{
    public function __construct(
        protected AboutUsService $aboutUsService
    ) {}

    public function index(): View
    {
        $aboutUs = $this->aboutUsService->getAll(
            archived: request()->input('Archived') == 'true'
        );

        return view('AboutUs.Index', compact('aboutUs'));
    }

    public function create(): View
    {
        return view('AboutUs.Create');
    }

    public function store(StoreAboutUsRequest $request): RedirectResponse
    {
        $this->aboutUsService->createAboutUs($request->validated());

        return redirect()
            ->route('about.index')
            ->with('success', 'About Us created successfully!');
    }

    public function edit(string $id): View
    {
        $about = $this->aboutUsService->findAboutUs($id);

        return view('AboutUs.Edit', compact('about'));
    }

    public function update(UpdateAboutUsRequest $request, string $id): RedirectResponse
    {
        $this->aboutUsService->updateAboutUs($id, $request->validated());

        return redirect()
            ->route('about.index')
            ->with('success', 'About Us updated successfully!');
    }

    public function archive(string $id): RedirectResponse
    {
        $this->aboutUsService->archiveAboutUs($id);

        return redirect()
            ->route('about.index')
            ->with('success', 'About Us archived successfully!');
    }

    public function restore(string $id): RedirectResponse
    {
        $this->aboutUsService->restoreAboutUs($id);

        return redirect()
            ->route('about.index', ['Archived' => 'true'])
            ->with('success', 'About Us restored successfully!');
    }
}
