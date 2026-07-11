<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use Illuminate\Support\Facades\Artisan;

// رابط التثبيت التلقائي - شغله مرة واحدة فقط
Route::get('/install', function () {
    try {
        Artisan::call('migrate:fresh', ['--force' => true]);
        Artisan::call('db:seed', ['--force' => true]);
        return "تم بناء قاعدة البيانات وإضافة البيانات التجريبية بنجاح! <a href='/'>اذهب للمتجر</a>";
    } catch (\Exception $e) {
        return "خطأ: تأكد من إنشاء قاعدة بيانات باسم final_project_db في phpMyAdmin أولاً. التفاصيل: " . $e->getMessage();
    }
});

// Public Routes
Route::get('/', [ShopController::class, 'index'])->name('shop.index');
Route::get('/product/{product:slug}', [ShopController::class, 'show'])->name('shop.show');
Route::post('/product/{product}/order', [ShopController::class, 'placeOrder'])->name('order.place');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', ProductController::class);
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
});

require __DIR__.'/auth.php';
