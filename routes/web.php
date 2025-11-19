<?php

use App\Http\Controllers\EshopController;
use Illuminate\Support\Facades\Route;


Route::get('/', [EshopController::class, 'homepage'])->name('home');
Route::get('/admin/insert-product', [EshopController::class, 'insertProduct'])->name('insert_product');
Route::post('/admin/insert-product', [EshopController::class, 'storeProduct'])->name('store_product');
Route::get('/product-details/{id}', [EshopController::class, 'productDetails'])->name('product_details');

Route::get('/admin', [EshopController::class, 'dashboardAdmin'])->name('adminDashboard');
Route::get('/admin/stock', [EshopController::class, 'stockProduct'])->name('stock_product');
Route::delete('/admin/stock/{id}', [EshopController::class, 'deleteProduct'])->name('delete_product');
Route::get('/admin/product-view/{id}', [EshopController::class, 'productView'])->name('product_view');