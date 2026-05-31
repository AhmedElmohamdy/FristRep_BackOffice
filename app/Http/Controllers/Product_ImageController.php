<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class Product_ImageController extends Controller
{
    public function __construct(
        protected ProductImageService $productImageService
    ) {}

    public function store(Request $request, string $productId): RedirectResponse
    {
        $request->validate([
            'images'   => ['required', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $product = Product::findOrFail($productId);

        $this->productImageService->uploadImages($product, $request->file('images'));

        return back()->with('success', 'Images uploaded successfully!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $this->productImageService->deleteImage($id);

        return back()->with('success', 'Image deleted successfully!');
    }

    public function setPrimary(string $id): RedirectResponse
    {
        $this->productImageService->setPrimary($id);

        return back()->with('success', 'Primary image updated!');
    }

    public function updateSortOrder(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'order'   => ['required', 'array'],
            'order.*' => ['string'],
        ]);

        $this->productImageService->updateSortOrder($request->input('order'));

        return response()->json(['success' => true]);
    }
}
