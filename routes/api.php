<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {return $request->user();});
    Route::resources([
        'products' => \App\Http\Controllers\ProductController::class,
        'category' => \App\Http\Controllers\CategoryController::class,
    ]);
});
