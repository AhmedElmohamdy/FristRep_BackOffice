<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService,
    ) {}

    public function index(): View
    {
        $products = $this->productService->getProducts(
            archived:   request()->boolean('archived'),
            search:     request()->input('search'),
            categoryId: request()->input('category'),
        );

        $categories = $this->productService->getCategories();

        return view('Products.Index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = $this->productService->getCategories();
        return view('Products.Create', compact('categories'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data   = $request->validated();
        $images = $request->hasFile('images') ? $request->file('images') : [];
        unset($data['images']);

        $this->productService->createProduct($data, $images);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully!');
    }

    public function show(string $id): View
    {
        $product = $this->productService->findProduct($id);
        return view('Products.Show', compact('product'));
    }

    public function edit(string $id): View
    {
        $product    = $this->productService->findProduct($id);
        $categories = $this->productService->getCategories();
        return view('Products.Edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, string $id): RedirectResponse
    {
        $product   = $this->productService->findProduct($id);
        $data      = $request->validated();
        $newImages = $request->hasFile('images') ? $request->file('images') : [];
        unset($data['images']);

        $this->productService->updateProduct($product, $data, $newImages);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function archive(string $id): RedirectResponse
    {
        $this->productService->archiveProduct($id);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product archived successfully!');
    }

    public function restore(string $id): RedirectResponse
    {
        $this->productService->restoreProduct($id);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product restored successfully!');
    }
}
