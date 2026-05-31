<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use app\Models\Product;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {
    }

    public function index(): View
    {
        $products = $this->productService->getProducts(
            archived: request()->input('Archived') == 'true',
            search: request()->input('search'),
            categoryId: request()->input('category')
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
        $data = $request->validated();

        // ─── Extract images from request ──────────────
        $images = $request->hasFile('images')
            ? $request->file('images')   // array of files
            : [];

        // ─── Remove images from data array ────────────
        unset($data['images']);

        $this->productService->createProduct($data, $images);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully!');
    }

    public function edit(string $id): View
    {
        $product = $this->productService->findProduct($id);
        $categories = $this->productService->getCategories();

        return view('Products.Edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $newImages = $request->hasFile('images')
            ? $request->file('images')
            : [];

        unset($data['images']);

        $this->productService->updateProduct($product, $data, $newImages);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully!');
    }
    public function show(string $id): View
    {
        $product = $this->productService->findProduct($id);
        return view('Products.Show', compact('product'));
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
            ->route('products.index', ['Archived' => 'true'])
            ->with('success', 'Product restored successfully!');
    }
}
