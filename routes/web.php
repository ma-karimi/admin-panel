<?php

use App\Http\Controllers\Admin\ApiDocumentationController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\ImpersonationController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ContactCardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/c/{token}', [ContactCardController::class, 'show'])
    ->name('contact-cards.show');
Route::get('/c/{token}/vcard', [ContactCardController::class, 'downloadVcard'])
    ->name('contact-cards.vcard');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {
        Route::patch('blog-posts/{blogPost}/toggle-featured', [BlogPostController::class, 'toggleFeatured'])
            ->name('blog-posts.toggle-featured');
        Route::resource('blog-posts', BlogPostController::class)->except(['show']);
        Route::resource('blog-categories', BlogCategoryController::class)->except(['show']);
        Route::resource('users', UserController::class);
        Route::patch('employees/{employee}/display-mode', [EmployeeController::class, 'updateDisplayMode'])
            ->name('employees.display-mode');
        Route::get('employees/{employee}/qr-code', [EmployeeController::class, 'qrCode'])
            ->name('employees.qr-code');
        Route::resource('employees', EmployeeController::class);
        Route::post('users/{user}/impersonate', [ImpersonationController::class, 'impersonate'])
            ->name('users.impersonate');
        Route::post('impersonate/leave', [ImpersonationController::class, 'leave'])
            ->name('impersonate.leave');

        Route::middleware('role:super-admin')->group(function () {
            Route::resource('roles', RoleController::class)->except(['show']);
            Route::resource('permissions', PermissionController::class)->except(['show']);
        });

        Route::prefix('menu')->name('menu.')->group(function () {
            Route::get('/', [MenuController::class, 'index'])->name('index');
            Route::post('/', [MenuController::class, 'store'])->name('store');
            Route::post('/sync', [MenuController::class, 'sync'])->name('sync');
            Route::put('/{menu}', [MenuController::class, 'update'])->name('update');
            Route::delete('/{menu}', [MenuController::class, 'destroy'])->name('destroy');
        });

        Route::get('api-documentation/postman', [ApiDocumentationController::class, 'downloadPostman'])
            ->name('api-docs.postman');
    });
