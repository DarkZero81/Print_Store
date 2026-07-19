<?php

namespace Database\Factories;

use App\Models\Promo;
use Illuminate\Database\Eloquent\Factories\Factory;

class PromoFactory extends Factory
{
    protected $model = Promo::class;

    public function definition(): array
    {
        return [
            'title_ar' => fake('ar_AR')->sentence(),
            'title_en' => fake('en_US')->sentence(),
            'body_ar' => fake('ar_AR')->paragraph(),
            'body_en' => fake('en_US')->paragraph(),
            'image' => null,
            'active' => fake()->boolean(80),
            'published_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
