<?php

namespace Database\Seeders;

use App\Models\Size;
use Illuminate\Database\Seeder;

class SizeSeeder extends Seeder
{
    public function run(): void
    {
        $sizes = [
            ['label' => 'A4', 'width_cm' => 21, 'height_cm' => 29.7, 'price_modifier' => 0, 'is_default' => true],
            ['label' => 'A3', 'width_cm' => 29.7, 'height_cm' => 42, 'price_modifier' => 10, 'is_default' => false],
            ['label' => 'A2', 'width_cm' => 42, 'height_cm' => 59.4, 'price_modifier' => 20, 'is_default' => false],
            ['label' => 'A1', 'width_cm' => 59.4, 'height_cm' => 84.1, 'price_modifier' => 35, 'is_default' => false],
        ];

        foreach ($sizes as $size) {
            Size::firstOrCreate(['label' => $size['label']], $size);
        }
    }
}
