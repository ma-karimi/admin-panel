<?php

use App\Http\Controllers\Api\V2\BlogCategoryController;
use App\Http\Controllers\Api\V2\BlogPostController;
use App\Http\Controllers\Api\V2\CheckSlugController;
use App\Http\Controllers\Api\V2\MenuController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

Route::prefix('v2')->name('api.v2.')->group(function () {
    Route::get('/blog-posts', [BlogPostController::class, 'index'])->name('blog-posts.index');
    Route::get('/blog-posts/featured', [BlogPostController::class, 'featured'])->name('blog-posts.featured');
    Route::get('/blog-posts/{slug}', [BlogPostController::class, 'show'])->name('blog-posts.show');
    Route::get('/blog-categories/{slug}', BlogCategoryController::class)->name('blog-categories.show');
    Route::post('/mag/check-slug', CheckSlugController::class)->name('mag.check-slug');
    Route::get('/menus', MenuController::class)->name('menus.index');
});
