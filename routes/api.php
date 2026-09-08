<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductSellingUnitController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockInController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::resources([
        'products' => ProductController::class,
        'categories' => CategoryController::class,
        'selling-units' => ProductSellingUnitController::class,
        'suppliers' => SupplierController::class,
        'stock-in' => StockInController::class,
    ]);
});
