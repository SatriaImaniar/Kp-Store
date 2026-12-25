<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\SupportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/katalog', [StorefrontController::class, 'catalog'])->name('catalog');
Route::get('/produk/{product:slug}', [StorefrontController::class, 'show'])->name('product.show');

Route::get('/support', [SupportController::class, 'index'])->name('support.index');
Route::post('/support', [SupportController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('support.store');

Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])
    ->middleware('throttle:3,1')
    ->name('checkout.store');
Route::get('/order/{orderCode}', [CheckoutController::class, 'status'])->name('checkout.status');
Route::post('/order/{orderCode}/download/{item}', [CheckoutController::class, 'requestDownload'])
    ->middleware('throttle:5,1')
    ->name('checkout.download');

Route::get('/tiket/{ticketCode}', [SupportController::class, 'show'])->name('support.show');

Route::get('/download/{token}', [DownloadController::class, 'download'])
    ->middleware('throttle:10,1')
    ->name('download.token');

Route::get('/kp-admin/masuk', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/kp-admin/masuk', [AuthenticatedSessionController::class, 'store'])
    ->name('login.store');
Route::post('/kp-admin/keluar', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::post('/orders/{order}/approve', [AdminController::class, 'approveOrder'])->name('orders.approve');
    Route::post('/orders/{order}/cancel', [AdminController::class, 'cancelOrder'])->name('orders.cancel');
    Route::post('/orders/{order}/refund', [AdminController::class, 'refundOrder'])->name('orders.refund');
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [AdminController::class, 'destroyProduct'])->name('products.destroy');
    Route::post('/products/{product}/toggle', [AdminController::class, 'toggleProduct'])->name('products.toggle');

    // Manajemen tiket support
    Route::get('/tickets', [AdminController::class, 'tickets'])->name('tickets');
    Route::post('/tickets/{ticket}/reply', [AdminController::class, 'replyTicket'])->name('tickets.reply');
    Route::post('/tickets/{ticket}/close', [AdminController::class, 'closeTicket'])->name('tickets.close');

    // Audit log
    Route::get('/audit-log', [AdminController::class, 'auditLog'])->name('audit-log');
});

// Catch-all: tamu yang mengakses /admin/* mendapat 404.
// Ditempatkan setelah grup admin agar rute admin yang sah (dengan auth+admin) tetap tercocokkan.
// EnsureAdmin juga mengembalikan 404 untuk user non-admin yang sudah login.
Route::get('/admin/{any}', function () { abort(404); })->where('any', '.*');
