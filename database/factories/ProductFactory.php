<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\Size;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'slug' => fake()->unique()->slug(),
            'name_ar' => fake('ar_AR')->words(3, true),
            'name_en' => fake('en_US')->words(3, true),
            'description_ar' => fake('ar_AR')->paragraph(),
            'description_en' => fake('en_US')->paragraph(),
            'price' => fake()->randomFloat(2, 10, 500),
            'featured' => fake()->boolean(30),
            'cover_image' => null,
        ];
    }

    public function configure(): Factory
    {
        return $this->afterCreating(function (Product $product) {
            $product->images()->createMany([
                ['path' => 'products/'.fake()->uuid().'.jpg', 'sort_order' => 0],
                ['path' => 'products/'.fake()->uuid().'.jpg', 'sort_order' => 1],
            ]);

            $sizes = Size::inRandomOrder()->take(fake()->numberBetween(1, 3))->pluck('id');
            $product->sizes()->attach($sizes);

            $tags = Tag::inRandomOrder()->take(fake()->numberBetween(1, 3))->pluck('id');
            $product->tags()->attach($tags);
        });
    }
}
