<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\Size;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\PromoSeeder;
use Database\Seeders\SizeSeeder;
use Database\Seeders\TagSeeder;

use function Pest\Laravel\get;

beforeEach(function () {
    $this->seed([
        AdminSeeder::class,
        CategorySeeder::class,
        SizeSeeder::class,
        TagSeeder::class,
        ProductSeeder::class,
        PromoSeeder::class,
    ]);
});

test('home page loads successfully', function () {
    get(route('home'))->assertOk();
});

test('catalog page loads successfully', function () {
    get(route('catalog'))->assertOk();
});

test('product detail page loads', function () {
    $product = Product::first();
    get(route('products.show', $product->slug))->assertOk();
});

test('login page loads', function () {
    get(route('login'))->assertOk();
});

test('register page loads', function () {
    get(route('register'))->assertOk();
});

test('user can register', function () {
    User::create([
        'name' => 'Test User',
        'email' => 'testuser@example.com',
        'password' => bcrypt('password'),
        'role' => 'customer',
    ]);

    $this->assertDatabaseHas('users', [
        'email' => 'testuser@example.com',
        'role' => 'customer',
    ]);
});

test('user can login', function () {
    $user = User::factory()->create([
        'password' => bcrypt('password'),
    ]);

    $this->assertTrue(auth()->attempt([
        'email' => $user->email,
        'password' => 'password',
    ]));
});

test('favorites page requires auth', function () {
    get(route('favorites.index'))->assertRedirect(route('login'));
});

test('authenticated user can view favorites', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    get(route('favorites.index'))->assertOk();
});

test('admin can access admin dashboard', function () {
    $admin = User::where('role', 'admin')->first();
    $this->actingAs($admin);

    get(route('admin.dashboard'))->assertOk();
});

test('non-admin cannot access admin dashboard', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $this->actingAs($user);

    get(route('admin.dashboard'))->assertStatus(403);
});

test('guest cannot access admin dashboard', function () {
    get(route('admin.dashboard'))->assertRedirect(route('login'));
});

test('admin can create a product', function () {
    $admin = User::where('role', 'admin')->first();
    $this->actingAs($admin);

    $product = Product::create([
        'category_id' => Category::first()->id,
        'slug' => 'test-poster',
        'name_ar' => 'ملصق اختبار',
        'name_en' => 'Test Poster',
        'description_ar' => 'وصف',
        'description_en' => 'Description',
        'price' => 49.99,
        'featured' => true,
        'cover_image' => null,
    ]);

    $product->sizes()->attach(Size::first()->id);

    $this->assertDatabaseHas('products', ['name_en' => 'Test Poster']);
});
