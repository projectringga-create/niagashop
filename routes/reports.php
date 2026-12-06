<?php

use App\Http\Controllers\SalesReportController;
use Illuminate\Support\Facades\Route;

Route::middleware([
    'auth',
    'verified',
    'role:administrator|pegawai',
    'permission:view transactions',
])->prefix('reports')->name('reports.')->group(function () {
    Route::get('/sales', [SalesReportController::class, 'index'])
        ->name('sales.index');

    Route::get('/sales/pdf', [SalesReportController::class, 'pdf'])
        ->middleware('throttle:10,1')
        ->name('sales.pdf');
});
