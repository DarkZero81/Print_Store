<?php

namespace Database\Factories;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    protected $model = Tag::class;

    public function definition(): array
    {
        $nameAr = fake('ar_AR')->word();
        $nameEn = fake('en_US')->word();

        return [
            'slug' => fake()->unique()->slug(),
            'name_ar' => $nameAr,
            'name_en' => $nameEn,
        ];
    }
}
