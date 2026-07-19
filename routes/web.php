<?php

use App\Http\Middleware\Admin;
use App\Livewire\Admin\CategoriesManager;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\ProductsManager;
use App\Livewire\Admin\PromosManager;
use App\Livewire\Admin\SizesManager;
use App\Livewire\Admin\TagsManager;
use App\Livewire\Auth\LoginForm;
use App\Livewire\Auth\RegisterForm;
use App\Livewire\Catalog;
use App\Livewire\CategoryShow;
use App\Livewire\FavoritesList;
use App\Livewire\Home;
use App\Livewire\ProductShow;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');
Route::get('/catalog', Catalog::class)->name('catalog');
Route::get('/categories/{slug}', CategoryShow::class)->name('categories.show');
Route::get('/products/{slug}', ProductShow::class)->name('products.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', LoginForm::class)->name('login');
    Route::get('/register', RegisterForm::class)->name('register');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('home');
})->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/favorites', FavoritesList::class)->name('favorites.index');
});

Route::get('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['ar', 'en'])) {
        session()->put('locale', $locale);
    }

    return back();
})->name('locale.switch');

Route::middleware(['auth', Admin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');
    Route::get('/products', ProductsManager::class)->name('products');
    Route::get('/categories', CategoriesManager::class)->name('categories');
    Route::get('/tags', TagsManager::class)->name('tags');
    Route::get('/sizes', SizesManager::class)->name('sizes');
    Route::get('/promos', PromosManager::class)->name('promos');
});
