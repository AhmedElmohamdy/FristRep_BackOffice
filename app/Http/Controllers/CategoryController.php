<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Services\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService,
    ) {}

    public function index(Request $request): View
    {
        $categories = $this->categoryService->getCategories(
            archived: $request->boolean('archived'),
            search:   $request->input('search'),
        );

        return view('Categories.Index', compact('categories'));
    }

    public function create(): View
    {
        return view('Categories.Create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image');
        }

        $this->categoryService->createCategory($data);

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
        $category = $this->categoryService->findCategory($id);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image');
        }

        $this->categoryService->updateCategory($category, $data);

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
            ->route('categories.index')
            ->with('success', 'Category restored successfully!');
    }
}
