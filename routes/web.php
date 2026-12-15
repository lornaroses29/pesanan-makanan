<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\RestaurantController as AdminRestaurantController;
use App\Http\Controllers\ShopController;
use App\Http\Middleware\AdminPin;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');


Route::prefix('customer')->name('shop.')->controller(ShopController::class)->group(function () {
    Route::get('/', 'type')->name('type');
    Route::post('/type', 'setType')->name('type.set');
    Route::get('/menu', 'menu')->name('menu');
    Route::post('/cart/add', 'cartAdd')->name('cart.add');
    Route::post('/cart/item', 'cartItem')->name('cart.item');
    Route::post('/cart/clear', 'cartClear')->name('cart.clear');
    Route::get('/checkout', 'checkout')->name('checkout');
    Route::post('/order', 'order')->name('order');
    Route::get('/receipt/{order}', 'receipt')->name('receipt');
});


Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'form'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:6,1')->name('login.attempt');

    Route::middleware(AdminPin::class)->group(function () {
        Route::redirect('/', '/admin/orders');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::resource('orders', AdminOrderController::class);
        Route::resource('restaurants', AdminRestaurantController::class)->except('show');
        Route::resource('menus', AdminMenuController::class)->except('show');
    });
});
