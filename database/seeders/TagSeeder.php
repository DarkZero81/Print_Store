<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['slug' => 'art', 'name_ar' => 'فن', 'name_en' => 'Art'],
            ['slug' => 'minimal', 'name_ar' => 'بسيط', 'name_en' => 'Minimal'],
            ['slug' => 'vintage', 'name_ar' => 'كلاسيكي', 'name_en' => 'Vintage'],
            ['slug' => 'modern', 'name_ar' => 'حديث', 'name_en' => 'Modern'],
            ['slug' => 'cute', 'name_ar' => 'لطيف', 'name_en' => 'Cute'],
        ];

        foreach ($tags as $tag) {
            Tag::firstOrCreate(['slug' => $tag['slug']], $tag);
        }
    }
}
