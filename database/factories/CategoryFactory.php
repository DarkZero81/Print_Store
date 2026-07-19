<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $nameAr = fake('ar_AR')->word();
        $nameEn = fake('en_US')->word();

        return [
            'slug' => fake()->unique()->slug(),
            'name_ar' => $nameAr,
            'name_en' => $nameEn,
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }
}
