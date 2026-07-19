<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ProductShow extends Component
{
    public string $slug = '';

    public int $activeImage = 0;

    public function selectImage(int $index): void
    {
        $this->activeImage = $index;
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $product = Product::with(['category', 'images', 'sizes', 'tags'])
            ->where('slug', $this->slug)
            ->firstOrFail();

        $images = $product->images;

        return view('livewire.product-show', [
            'product' => $product,
            'images' => $images,
            'activeImage' => $this->activeImage,
        ])->title($product->name);
    }
}
