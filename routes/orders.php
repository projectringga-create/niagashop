<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/catalog', [CatalogController::class, 'index'])
    ->name('catalog.index');

Route::get('/catalog/{product}', [CatalogController::class, 'show'])
    ->whereNumber('product')
    ->name('catalog.show');

Route::middleware([
    'auth',
    'verified',
    'role:customer',
])->group(function () {
    Route::middleware('permission:view orders')->group(function () {
        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/create', [OrderController::class, 'create'])
            ->name('orders.create');

        Route::post('/orders', [OrderController::class, 'store'])
            ->name('orders.store');

        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->whereNumber('order')
            ->name('orders.show');

        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])
            ->whereNumber('order')
            ->name('orders.cancel');

        Route::post('/orders/{order}/payment', [PaymentController::class, 'store'])
            ->whereNumber('order')
            ->name('orders.payment.store');
    });
});

Route::middleware([
    'auth',
    'verified',
    'role:administrator|pegawai',
    'permission:view orders',
])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/orders', [OrderController::class, 'staffIndex'])
        ->name('orders.index');

    Route::get('/orders/{order}', [OrderController::class, 'staffShow'])
        ->whereNumber('order')
        ->name('orders.show');

    Route::middleware('permission:manage orders')->group(function () {
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])
            ->whereNumber('order')
            ->name('orders.cancel');

        Route::middleware('permission:manage transactions')->group(function () {
            Route::post('/orders/{order}/complete', [OrderController::class, 'complete'])
                ->whereNumber('order')
                ->name('orders.complete');

            Route::post('/orders/{order}/payment/verify', [PaymentController::class, 'verify'])
                ->whereNumber('order')
                ->name('orders.payment.verify');

            Route::post('/orders/{order}/payment/reject', [PaymentController::class, 'reject'])
                ->whereNumber('order')
                ->name('orders.payment.reject');
        });
    });
});
