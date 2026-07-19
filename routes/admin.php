<?php

use App\Livewire\Admin\CategoriesManager;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\ProductsManager;
use App\Livewire\Admin\PromosManager;
use App\Livewire\Admin\SizesManager;
use App\Livewire\Admin\TagsManager;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');
    Route::get('/products', ProductsManager::class)->name('products');
    Route::get('/categories', CategoriesManager::class)->name('categories');
    Route::get('/tags', TagsManager::class)->name('tags');
    Route::get('/sizes', SizesManager::class)->name('sizes');
    Route::get('/promos', PromosManager::class)->name('promos');
});
