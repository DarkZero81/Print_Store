<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    private array $palette = [
        ['#6366f1', '#a855f7'],
        ['#ec4899', '#f43f5e'],
        ['#0ea5e9', '#22d3ee'],
        ['#10b981', '#84cc16'],
        ['#f59e0b', '#f97316'],
        ['#8b5cf6', '#6366f1'],
        ['#14b8a6', '#06b6d4'],
        ['#f43f5e', '#fb7185'],
    ];

    public function run(): void
    {
        Product::factory()->count(12)->create();

        $this->generateImages();
    }

    /**
     * Generate placeholder SVG images for products missing a cover image.
     */
    public function generateImages(): void
    {
        $colorIndex = 0;

        foreach (Product::whereNull('cover_image')->with('category')->get() as $product) {
            $count = rand(1, 3);
            $paths = [];

            for ($i = 0; $i < $count; $i++) {
                $colors = $this->palette[($colorIndex + $i) % count($this->palette)];
                $label = $product->{'name_'.app()->getLocale()} ?: $product->name_en;
                $svg = $this->buildSvg($label, $colors, $i);
                $filename = 'products/'.uniqid('prod_', true).'.svg';
                Storage::disk('public')->put($filename, $svg);
                $paths[] = $filename;
            }

            $colorIndex++;

            if (empty($paths)) {
                continue;
            }

            $product->update(['cover_image' => $paths[0]]);

            foreach ($paths as $sort => $path) {
                $product->images()->firstOrCreate(['path' => $path], ['sort_order' => $sort]);
            }
        }
    }

    private function buildSvg(string $label, array $colors, int $variant): string
    {
        $label = htmlspecialchars(substr($label, 0, 24), ENT_QUOTES);
        $bg1 = $colors[0];
        $bg2 = $colors[1];
        $angle = ($variant * 45) % 360;

        if ($variant % 3 === 0) {
            $shapes = '<circle cx="320" cy="240" r="160" fill="white" fill-opacity="0.12"/>'
                .'<circle cx="200" cy="160" r="90" fill="white" fill-opacity="0.10"/>';
        } elseif ($variant % 3 === 1) {
            $shapes = '<rect x="80" y="80" width="280" height="280" rx="24" fill="white" fill-opacity="0.12" transform="rotate(15 320 240)"/>';
        } else {
            $shapes = '<polygon points="320,80 520,400 120,400" fill="white" fill-opacity="0.12"/>';
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="640" height="480" viewBox="0 0 640 480">
  <defs>
    <linearGradient id="g" gradientTransform="rotate({$angle})">
      <stop offset="0%" stop-color="{$bg1}"/>
      <stop offset="100%" stop-color="{$bg2}"/>
    </linearGradient>
  </defs>
  <rect width="640" height="480" fill="url(#g)"/>
  {$shapes}
  <text x="320" y="250" font-family="sans-serif" font-size="34" font-weight="700" fill="white" text-anchor="middle">{$label}</text>
</svg>
SVG;
    }
}
