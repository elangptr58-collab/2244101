<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CategoryBlogController;

Route::apiResource('category-blog', CategoryBlogController::class);
Route::apiResource('banners', BannerController::class);
