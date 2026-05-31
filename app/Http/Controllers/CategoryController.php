<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Services\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService
    ) {}

    public function index(): View
    {
        $categories = $this->categoryService->getCategories(
            archived: request()->input('Archived') == 'true',
            search: request()->input('search')
        );

        return view('Categories.Index', compact('categories'));
    }

    public function create(): View
    {
        return view('Categories.Create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $this->categoryService->createCategory($request->validated());

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category created successfully!');
    }

    public function edit(string $id): View
    {
        $category = $this->categoryService->findCategory($id);

        return view('Categories.Edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, string $id): RedirectResponse
    {
        $this->categoryService->updateCategory($id, $request->validated());

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated successfully!');
    }

    public function archive(string $id): RedirectResponse
    {
        $this->categoryService->archiveCategory($id);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category archived successfully!');
    }

    public function restore(string $id): RedirectResponse
    {
        $this->categoryService->restoreCategory($id);

        return redirect()
            ->route('categories.index', ['Archived' => 'true'])
            ->with('success', 'Category restored successfully!');
    }
}
