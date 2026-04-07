<?php

use Illuminate\Support\Facades\Route;

// FRONTEND (Shop)
use App\Http\Controllers\Shop\ProductController as ShopProductController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\OrderController as ShopOrderController;
use App\Http\Controllers\Shop\PageController;
use App\Http\Controllers\Shop\CareAssistantController;

// ADMIN
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\DeliveryZipController;

/*
|--------------------------------------------------------------------------
| Language Switch (DE/EN)
|--------------------------------------------------------------------------
*/
Route::get('/lang/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'de'])) {
        abort(400);
    }

    session(['locale' => $locale]);

    return back();
})->name('lang.switch');

/*
|--------------------------------------------------------------------------
| SHOP (Frontend)
|--------------------------------------------------------------------------
*/
Route::get('/', [ShopProductController::class, 'index'])->name('shop.home');
Route::get('/products/{product:slug}', [ShopProductController::class, 'show'])->name('shop.products.show');

Route::get('/cart', [CartController::class, 'index'])->name('shop.cart.index');
Route::post('/cart/add/{product:slug}', [CartController::class, 'add'])->name('shop.cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('shop.cart.update');
Route::post('/cart/remove/{productId}', [CartController::class, 'remove'])->name('shop.cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('shop.cart.clear');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('shop.checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('shop.checkout.store');

Route::get('/order/success/{order:order_number}', [ShopOrderController::class, 'success'])
    ->name('shop.order.success');

Route::get('/about', [PageController::class, 'about'])->name('shop.about');
Route::get('/delivery', [PageController::class, 'delivery'])->name('shop.delivery');

Route::get('/care-assistant', [CareAssistantController::class, 'index'])->name('shop.care.index');
Route::post('/care-assistant', [CareAssistantController::class, 'ask'])->name('shop.care.ask');
Route::post('/care-assistant/clear', [CareAssistantController::class, 'clear'])->name('shop.care.clear');

/*
|--------------------------------------------------------------------------
| ADMIN (auth only)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/products');

    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);

    Route::get('orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'update'])->name('orders.update');

    Route::resource('delivery-zips', \App\Http\Controllers\Admin\DeliveryZipController::class)->except(['show']);
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';