<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::patch('/profile/photo', [ProfileController::class, 'updatePhoto'])
        ->name('profile.photo.update');

    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])
        ->name('profile.photo.destroy');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::middleware([
    'auth',
    'verified',
    'role:administrator',
    'permission:manage users',
])->group(function () {
    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    Route::middleware('permission:manage roles')->group(function () {
        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::get('/users/{user}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{user}', [UserController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');
    });
});

Route::middleware([
    'auth',
    'verified',
    'role:administrator|pegawai',
])->group(function () {
    Route::get('/categories', [CategoryController::class, 'index'])
        ->middleware('permission:view products')
        ->name('categories.index');

    Route::middleware('permission:create products')->group(function () {
        Route::get('/categories/create', [CategoryController::class, 'create'])
            ->name('categories.create');

        Route::post('/categories', [CategoryController::class, 'store'])
            ->name('categories.store');
    });

    Route::middleware('permission:edit products')->group(function () {
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])
            ->name('categories.edit');

        Route::put('/categories/{category}', [CategoryController::class, 'update'])
            ->name('categories.update');
    });

    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
        ->middleware(['role:administrator', 'permission:delete products'])
        ->name('categories.destroy');

    Route::get('/products', [ProductController::class, 'index'])
        ->middleware('permission:view products')
        ->name('products.index');

    Route::middleware('permission:create products')->group(function () {
        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [ProductController::class, 'store'])
            ->name('products.store');
    });

    Route::middleware('permission:edit products')->group(function () {
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
            ->name('products.edit');

        Route::put('/products/{product}', [ProductController::class, 'update'])
            ->name('products.update');
    });

    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->middleware(['role:administrator', 'permission:delete products'])
        ->name('products.destroy');

    Route::get('/purchases', [PurchaseController::class, 'index'])
        ->middleware('permission:view transactions')
        ->name('purchases.index');

    Route::middleware('permission:manage transactions')->group(function () {
        Route::get('/purchases/create', [PurchaseController::class, 'create'])
            ->name('purchases.create');

        Route::post('/purchases', [PurchaseController::class, 'store'])
            ->name('purchases.store');
    });

    Route::get('/purchases/{purchase}', [PurchaseController::class, 'show'])
        ->middleware('permission:view transactions')
        ->whereNumber('purchase')
        ->name('purchases.show');
});

Route::middleware([
    'auth',
    'verified',
    'role:administrator|pegawai',
])->group(function () {
    Route::get('/sales', [SaleController::class, 'index'])
        ->middleware('permission:view transactions')
        ->name('sales.index');

    Route::middleware('permission:manage transactions')->group(function () {
        Route::get('/sales/create', [SaleController::class, 'create'])
            ->name('sales.create');

        Route::post('/sales', [SaleController::class, 'store'])
            ->name('sales.store');
    });

    Route::get('/sales/{sale}', [SaleController::class, 'show'])
        ->middleware('permission:view transactions')
        ->whereNumber('sale')
        ->name('sales.show');
});

Route::post('/sales/{sale}/payment', [\App\Http\Controllers\SalePaymentController::class, 'store'])
    ->middleware([
        'auth',
        'verified',
        'role:administrator|pegawai',
        'permission:view transactions',
        'permission:manage transactions',
    ])
    ->whereNumber('sale')
    ->name('sales.payment.store');

require __DIR__.'/orders.php';

require __DIR__.'/reports.php';

require __DIR__.'/auth.php';
