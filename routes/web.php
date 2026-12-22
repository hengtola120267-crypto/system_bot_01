<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoffeeShopController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;

// ផ្នែកអតិថិជន (Homepage & Cart & Order)
Route::get('/', [CoffeeShopController::class, 'index'])->name('home');
Route::get('/shopping/show_menu', [CoffeeShopController::class, 'index'])->name('shop.menu');
Route::post('/order/submit', [CoffeeShopController::class, 'submitOrder'])->name('order.submit');

// ផ្នែក Admin Login & Logout
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');

// គាំទ្រទាំង POST និង GET ដើម្បីកុំឱ្យ error ពេល Blade form ផ្ញើ POST ឬ link ហៅ GET
Route::match(['get', 'post'], '/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Products
    Route::get('/products', [AdminController::class, 'products'])->name('product.index');
    Route::get('/products-list', [AdminController::class, 'products'])->name('products.index');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('product.store');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('product.update');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('product.delete');

    // Orders
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/orders-list', [AdminController::class, 'orders'])->name('orders.index');
    Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('order.status');

    // Categories (ដាក់ទាំង categories.index និង category.index ឱ្យត្រូវគ្នាគ្រប់ view)
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories-overview', [CategoryController::class, 'index'])->name('category.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('category.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');

    // Customers
    Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
    Route::post('/customers', [AdminController::class, 'storeCustomer'])->name('customer.store');

    // Logout Confirmation Page
    Route::get('/logout-confirm', function () {
        return view('admin.logout');
    })->name('logout.page');
});