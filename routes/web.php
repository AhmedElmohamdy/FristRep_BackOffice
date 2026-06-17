<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Product_ImageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ReviewController;



Route::get('/', [DashboardController::class, 'index'])->middleware(['auth', 'role:admin'])->name('dashboard');


Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {


        Route::controller(AdminController::class)->group(function () {
            Route::get('admins', 'index')->name('admins.index');
            Route::get('admins/create', 'create')->name('admins.create');
            Route::post('admins', 'store')->name('admins.store');
            Route::get('admins/{id}/edit', 'edit')->name('admins.edit');
            Route::put('admins/{id}', 'update')->name('admins.update');
            Route::delete('admins/{id}/archive', 'archive')->name('admins.archive');
            Route::post('admins/{id}/restore', 'restore')->name('admins.restore');
        });

        Route::controller(CategoryController::class)->group(function () {
            Route::get('categories', 'index')->name('categories.index');
            Route::get('categories/create', 'create')->name('categories.create');
            Route::post('categories', 'store')->name('categories.store');
            Route::get('categories/{id}/edit', 'edit')->name('categories.edit');
            Route::put('categories/{id}', 'update')->name('categories.update');
            Route::delete('categories/{id}/archive', 'archive')->name('categories.archive');
            Route::post('categories/{id}/restore', 'restore')->name('categories.restore');
        });
        Route::controller(ProductController::class)->group(function () {
            Route::get('products', 'index')->name('products.index');
            Route::get('products/create', 'create')->name('products.create');
            Route::post('products', 'store')->name('products.store');
            Route::get('products/{id}/edit', 'edit')->name('products.edit');
            Route::put('products/{id}', 'update')->name('products.update');
            Route::get('products/{id}', 'show')->name('products.show');
            Route::delete('products/{id}/archive', 'archive')->name('products.archive');
            Route::post('products/{id}/restore', 'restore')->name('products.restore');
        });
        Route::controller(Product_ImageController::class)->group(function () {
            Route::post('products/{productId}/images', 'store')->name('product.images.store');
            Route::delete('product-images/{id}', 'destroy')->name('product.images.destroy');
            Route::post('product-images/{id}/set-primary', 'setPrimary')->name('product.images.setPrimary');
            Route::post('product-images/sort-order', 'updateSortOrder')->name('product.images.sortOrder');
        });
        Route::controller(OrderController::class)->group(function () {
            Route::get('orders', 'index')->name('orders.index');
            Route::get('orders/{id}', 'show')->name('orders.show');
            Route::post('orders/{id}/status', 'updateStatus')->name('orders.updateStatus');
            Route::post('orders/{id}/payment-status', 'updatePaymentStatus')->name('orders.updatePaymentStatus');
            Route::delete('orders/{id}/archive', 'archive')->name('orders.archive');
            Route::post('orders/{id}/restore', 'restore')->name('orders.restore');
        });



            Route::controller(UserController::class)->group(function () {
                Route::get('users', 'index')->name('users.index');
                Route::get('users/{id}/edit', 'edit')->name('users.edit');
                Route::put('users/{id}', 'update')->name('users.update');
                Route::get('users/{id}', 'show')->name('users.show');
                Route::delete('users/{id}/archive', 'archive')->name('users.archive');
                Route::post('users/{id}/restore', 'restore')->name('users.restore');
            });


            Route::controller(SliderController::class)->group(function () {
                Route::get('sliders', 'index')->name('sliders.index');
                Route::get('sliders/create', 'create')->name('sliders.create');
                Route::post('sliders', 'store')->name('sliders.store');
                Route::get('sliders/{id}/edit', 'edit')->name('sliders.edit');
                Route::put('sliders/{id}', 'update')->name('sliders.update');
                Route::delete('sliders/{id}/archive', 'archive')->name('sliders.archive');
                Route::post('sliders/{id}/restore', 'restore')->name('sliders.restore');
            });

            Route::controller(AboutUsController::class)->group(function () {
                Route::get('about', 'index')->name('about.index');
                Route::get('about/create', 'create')->name('about.create');
                Route::post('about', 'store')->name('about.store');
                Route::get('about/{id}/edit', 'edit')->name('about.edit');
                Route::put('about/{id}', 'update')->name('about.update');
                Route::delete('about/{id}/archive', 'archive')->name('about.archive');
                Route::post('about/{id}/restore', 'restore')->name('about.restore');
            });

            Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
            Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        });

        Route::controller(ReviewController::class)->group(function () {
            Route::get('reviews', 'index')->name('reviews.index');
            Route::post('reviews/{id}/approve', 'approve')->name('reviews.approve');
            Route::delete('reviews/{id}/reject', 'reject')->name('reviews.reject');
        });


require __DIR__ . '/auth.php';
