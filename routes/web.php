<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

Route::get('/export-pdf', [ProductController::class, 'exportPdf'])->name('products.pdf');
Route::get('/export-excel', [ProductController::class, 'exportExcel'])->name('products.excel');
Route::post('/import-excel', [ProductController::class, 'importExcel'])->name('products.import');
