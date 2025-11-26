<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryBlogController;
use App\Http\Controllers\SettingSeoController;

use App\Http\Controllers\PageController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/seo', [SettingSeoController::class, 'index'])->name('admin.seo.index');
Route::post('/admin/seo', [SettingSeoController::class, 'update'])->name('admin.seo.update');

Route::resource('category_blogs', CategoryBlogController::class);
Route::resource('categories', CategoryController::class);
// admin pages
Route::resource('pages', PageController::class);

// frontend static pages
Route::get('/{slug}', [PageController::class, 'showBySlug'])
     ->where('slug', '[A-Za-z0-9\-]+')
     ->name('page.show');
