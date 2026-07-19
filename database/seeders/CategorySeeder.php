<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'stickers', 'name_ar' => 'ملصقات', 'name_en' => 'Stickers', 'sort_order' => 1],
            ['slug' => 'posters', 'name_ar' => 'بوسترات', 'name_en' => 'Posters', 'sort_order' => 2],
            ['slug' => 'prints', 'name_ar' => 'مطبوعات', 'name_en' => 'Prints', 'sort_order' => 3],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
